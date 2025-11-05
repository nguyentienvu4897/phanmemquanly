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
                <div class="form-group custom-group">
                    <label class="required-label">Diễn giải</label>
                    <textarea class="form-control"
                              ng-model="form.note"></textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['note']">
                        <strong><% errors['note'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Danh sách đơn hàng, hợp đồng đủ điều kiện hạch toán hoa hồng tháng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                <th ng-if="form.mode != 'show'">
                                    <div class="border-checkbox-section" title="Cần xuất">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                            <label class="border-checkbox-label m-0" for="checkAll"></label>
                                        </div>
                                    </div>
                                </th>
                                <th class="text-center v-align-middle">Đơn hàng/Hợp đồng</th>
                                <th class="text-center v-align-middle">PYCXH</th>
                                <th class="text-center v-align-middle">Khách hàng</th>
                                <th class="text-center v-align-middle">Điều kiện hưởng HH tháng</th>
                                <th class="text-center v-align-middle">Số tiền đã thanh toán</th>
                                <th class="text-center v-align-middle">Nhân viên</th>
                                <th class="text-center v-align-middle">Số dư hoa hồng tháng</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat-start="item in form.details" ng-class="{'disabled': !item.checked, 'invalid': item.can_request == false}">
                                <td class="v-align-middle text-center" rowspan="<% item.employees.length %>"><b class=""><% $index + 1 %></b></td>
                                <td class="v-align-middle text-center" rowspan="<% item.employees.length %>" ng-if="form.mode != 'show'">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="items<% $index %>" ng-model="item.checked">
                                            <label class="border-checkbox-label m-0" for="items<% $index %>"></label>
                                        </div>
                                    </div>
                                </td>
                                <td class="v-align-middle" rowspan="<% item.employees.length %>">
                                    <b class=""><% item.contractable_code %></b>
                                </td>
                                <td class="v-align-middle" rowspan="<% item.employees.length %>"><% item.product_export_request_code || item.borrow_sell_request_code %></td>
                                <td class="v-align-middle" rowspan="<% item.employees.length %>"><% item.customer_code %> - <% item.customer_name %></td>
                                <td class="v-align-middle" rowspan="<% item.employees.length %>"><% item.amount_commission_condition | number:0 %></td>
                                <td class="v-align-middle" rowspan="<% item.employees.length %>"><% item.amount_paid | number:0 %></td>
                                <td><% item.employees[0].fullname %></td>
                                <td class="text-right "><% item.employees[0].debt | number:0 %></td>
                            </tr>
                            <tr ng-repeat-end ng-repeat="employee in item.employees track by $index" ng-if="$index > 0" ng-class="{'disabled': !item.checked, 'invalid': item.can_request == false}">
                                <td><% employee.fullname %></td>
                                <td class="text-right"><% employee.debt | number:0 %></td>
                            </tr>
                            </tbody>
                            <tfoot ng-if="form.details">
                            <tr class="text-bold">
                                <td colspan="8" class="text-right" ng-if="form.mode != 'show'">Tổng</td>
                                <td colspan="7" class="text-right" ng-if="form.mode == 'show'">Tổng</td>
                                <td class="text-right"><% form.amount | number:0 %></td>
                            </tr>
                            </tfoot>
                        </table>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['request_ids']">
                            <strong><% errors['request_ids'][0] %></strong>
                        </span>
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

        <div class="text-right">
            @if(isset($data) && \Auth::user()->can('Duyệt yêu cầu hạch toán hoa hồng tháng'))
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                        ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                <a type="button" class="btn btn-success btn-cons" ng-click="redirect()" href="#">
                    <i class="fa fa-check"></i> Lập phiếu kế toán
                </a>
            @elseif(!isset($data) || ($data['status'] == 1))
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
                        ng-disabled="loading.submit || form.can_not_submit_data" ng-if="form.mode != 'show'">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
                        ng-disabled="loading.submit || form.can_not_submit_data" ng-if="form.mode != 'show'">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu & Gửi
                </button>
            @endif
            <a href="{{ route('monthlyCommissionAccountingRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
