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
    background: -webkit-linear-gradient(top,#e4e4e4 0,#e4e4e4 47%,#e4e4e4 100%)
}
.v-table th {
    /*white-space: nowrap;*/
    min-width: 230px;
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
                    {{-- <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-value="form.code" disabled />
                        </div>
                    </div> --}}

                    @if($data->bill_adjust_dept_request_id)
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Mã phiếu yêu cầu điều chỉnh công nợ</label>
                            <div class="form-control">
                                <a href="{{route('bill_adjust_dept_request.show', $data->bill_adjust_dept_request_id)}}"
                                    target="_blank">
                                    <% form.bill_adjust_dept_request_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if ($data->addition_accounting_request_id)
                    <div class="col-md-3">
                        <div class="form-group custom-group" ng-if="form.addition_accounting_request_id">
                            <label>Phiếu yêu cầu hạch toán bổ sung</label>
                            <div class="form-control">
                                <a href="{{route('additionAccountingRequest.show', $data->addition_accounting_request_id)}}"
                                    target="_blank">
                                    <% form.addition_accounting_request_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if ($data->monthly_commission_accounting_request_id)
                    <div class="col-md-3">
                        <div class="form-group custom-group" ng-if="form.monthly_commission_accounting_request_id">
                            <label>Phiếu yêu cầu hạch toán hoa hồng tháng</label>
                            <div class="form-control">
                                <a href="{{route('monthlyCommissionAccountingRequest.show', $data->monthly_commission_accounting_request_id)}}"
                                    target="_blank">
                                    <% form.monthly_commission_accounting_request_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting"  disabled/>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại tiền</label>
                            <select class="form-control" ng-model="form.type_money_id" disabled>
                                <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.type_money_id">
                                    <% t.name %>
                                </option>
                            </select>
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
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải</label>
                            <input class="form-control" ng-model="form.note" disabled />
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item mb-0" ng-repeat="d in form.documents">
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12" >
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border v-table">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="min-width: 50px">STT</th>
                                        <th rowspan="2">Số tài khoản <span class="text-danger">*</span></th>
                                        <th rowspan="2">Tên tài khoản</th>
                                        <th rowspan="2">Mã khách <span class="text-danger">*</span></th>
                                        <th rowspan="2">Tên khách</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Phát sinh nợ</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Phát sinh có</th>
                                        <th rowspan="2">Diễn giải</th>
                                        <th rowspan="2">Đơn hàng/Hợp đồng</th>
                                        <th rowspan="2">Số phiếu yc xuất hàng</th>
                                        <th rowspan="2">NVKD</th>
                                        <th rowspan="2">Mã phí</th>
                                        <th rowspan="2">Mã vụ việc</th>
                                        <th rowspan="2">Mã khế ước</th>
                                        <th rowspan="2">Ngân hàng</th>
                                        <th rowspan="2">STK ngân hàng</th>
                                        <th rowspan="2" style="min-width: 50px">Nhóm định khoản</th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th><% form.currency_name %></th>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %>></th>
                                        <th><% form.currency_name %></th>
                                    </tr>

                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle" style="width: 200px;">
                                            <select class="form-control" ng-select2 ng-model="detail.account_id" disabled>
                                                <option ng-repeat="acc in accounts" ng-value="acc.id" ng-selected="detail.account_id == acc.id">
                                                    <% acc.identify_number %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle">
                                            <div class="input-group mb-0"><% detail.objectable_code %></div>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.objectable_name %></td>
                                        <td class="text-right v-align-middle">
                                            <span><% detail.money_value_dept %></span>
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            <span><% detail.money_value_dept_exchange %></span>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <span><% detail.money_value_has %></span>
                                        </td>
                                        <td class="text-right v-align-middle" ng-if="form.is_foreign">
                                            <span><% detail.money_value_has_exchange %></span>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.note %></td>
                                        <td class="text-left v-align-middle"  ng-if="(form.type != 1 && form.type != 5)">
                                            <% detail.contract_code %>
                                            <div class="border-checkbox-section mt-1" ng-if="detail.is_begin">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_begin" disabled>
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Số dư đầu kì</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-left v-align-middle"  ng-if="(form.type == 1 || form.type == 5)">
                                            <% detail.contract_code  %>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.exportable_code %></td>
                                        <td class="text-right v-align-middle"><% detail.contract_created_by %></td>
                                        <td class="text-left v-align-middle"><% detail.cost_debt.code %> - <% detail.cost_debt.name %> </td>
                                        <td class="text-left v-align-middle"><% detail.work.code %> - <% detail.work.name %> </td>
                                        <td class="text-left v-align-middle"></td>
                                        <td class="text-left v-align-middle"><% detail.bank_code %> - <% detail.bank_name %> </td>
                                        <td class="text-left v-align-middle" style="min-width: 500px;">
                                            <select class="form-control" ng-model="detail.bank_account_number" disabled>
                                                <option ng-repeat="t in detail.company_accounts track by $index" value="<% t.account_number %>" ng-selected="t.account_number == detail.bank_account_number">
                                                    <% t.account_number %> - <% t.currency.name %> - <% t.account_name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle"><% detail.group_record %></td>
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
