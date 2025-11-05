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
    .basic-table {
        max-height: calc(100vh - 100px);
        width: 100%;
        overflow: scroll;
    }
    .basic-table .table {
        border-collapse: collapse;
        border-radius: 0.25em;
    }
    .basic-table th, .basic-table td {
        white-space: nowrap;
        padding: 0.25rem 0.5rem;
    }
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }

    .blur-color {
        color: #e9e9e9 !important;
    }
    .blur-color a{
        color: #e9e9e9 !important;
    }
    .blur-color input{
        display: none;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header  d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đến ngày</label>
                            <input class="form-control date" ng-model="form.date_to" ng-disabled="show" ng-change="form.changeDateTo()"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_to[0] %></strong>
                            </span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting" disabled/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_accounting[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Phòng ban</label>
                            <select class="form-control select2" ng-model="form.department_settlement_id" ng-change="onChangeDepartment()" ng-disabled="show">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="t in departments track by $index" ng-value="t.id" ng-selected="t.id == form.department_settlement_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.department_settlement_id[0] %></strong>
                            </span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Bộ phận</label>
                            <select class="form-control select2" ng-model="form.part_settlement_id" ng-change="onChangePart()" ng-disabled="show">
                                <option value="">Chọn bộ phận</option>
                                <option ng-repeat="t in parts track by $index" ng-value="t.id" ng-selected="t.id == form.part_settlement_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.part_settlement_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show"/>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                    {{-- <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!show">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments" ng-if="!show"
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
                                           accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!show">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                       ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div> --}}

                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
                <div class="d-flex">
                    <button class="btn btn-info btn-add" ng-click="form.calculateSettlement()" ng-disabled="form.loading_calculate" ng-if="!show">
                        <i  ng-if="!form.loading_calculate" class="fa fa-plus" style="cursor: pointer;"></i>
                        <i ng-if="form.loading_calculate" class="fa fa-spin fa-spinner"></i>
                        Lập quyết toán tháng
                    </button>
                </div>
            </div>
            <div class="card-block" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border table-hover">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="space-normal">STT</th>
                                        <th rowspan="2" class="space-normal">Nhân viên</th>
                                        <th rowspan="2" class="space-normal td-width-500">Khách hàng</th>
                                        <th rowspan="2" class="space-normal" >Phiếu xuất</th>
                                        <th rowspan="2" class="space-normal">Ngày xuất hàng</th>
                                        <th colspan="2" class="space-normal">Thưởng năng suất tháng</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    <tr class="text-bold-small" style="font-size: 13px" >
                                        <td colspan="5" class="text-center v-align-middle">Tổng cộng</td>
                                        <td class="text-right v-align-middle"><% form.sum_commission_month | number:0 %></td>
                                    </tr>
                                    <tr class="text-bold-small text-danger" style="font-size: 13px" ng-repeat-start="employee in form.employees track by $index">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle"><% employee.employee_code %> - <% employee.employee_name %></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"></td>
                                        <td class="text-right v-align-middle"><% employee.sum_commission_month | number:0 %></td>
                                    </tr>
                                    <tr ng-repeat="contract in employee.contracts track by $index">
                                        <td class="text-center v-align-middle"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                                        <td class="text-left v-align-middle">
                                            <span ng-bind-html="trustAsHtml(form.getContractLink(contract))"></span>
                                        </td>
                                        <td class="text-left v-align-middle td-width-500"><% contract.customer_code %> - <% contract.customer_name %></td>
                                        <td class="text-left v-align-middle">
                                            <span ng-if="contract.exportable_id">
                                                <span ng-bind-html="trustAsHtml(form.getExportableLink(contract))"></span>
                                                (<span ng-bind-html="trustAsHtml(form.getExportableRequestLink(contract))"></span>)
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle"><% contract.exportable_date_accounting | toDate | date:'dd/MM/yyyy' %></td>
                                        <td class="text-right v-align-middle"><% contract.commission_month | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.employees.length == 0">
                                        <td colspan="6">Không có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.employees[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
