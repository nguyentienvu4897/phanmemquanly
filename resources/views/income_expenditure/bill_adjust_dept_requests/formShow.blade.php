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
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-value="form.code" disabled />
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.bill_income_report_code">
                        <div class="form-group custom-group">
                            <label>Mã phiếu báo có</label>
                            <input class="form-control" ng-value="form.bill_income_report_code" disabled />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Người tạo</label>
                            <input class="form-control" ng-model="form.created_by_name" disabled />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Phòng ban</label>
                            <input class="form-control" ng-model="form.department_name" disabled />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải</label>
                            <textarea class="form-control" ng-model="form.note" disabled></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" ng-model="form.note_reject"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note_reject[0] %></strong>
                            </span>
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
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th colspan="5">Điều chỉnh từ</th>
                                        <th colspan="5">Điều chỉnh đến</th>
                                    </tr>
                                    <tr>
                                        <th>Khách hàng</th>
                                        <th>Hợp đồng/Đơn hàng</th>
                                        <th>Số phiếu yc xuất hàng</th>
                                        <th>NVKD</th>
                                        <th>Số tiền</th>
                                        <th>Khách hàng</th>
                                        <th>Hợp đồng/Đơn hàng</th>
                                        <th>Số phiếu yc xuất hàng</th>
                                        <th>NVKD</th>
                                        <th>Số tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="detail in form.details">
                                        <td rowspan="<% detail.items.length + 1 %>" class="text-left v-align-middle"><% detail.customer_old_name %></td>
                                        <td rowspan="<% detail.items.length + 1 %>" class="text-left v-align-middle">
                                            <% detail.contract_old_code %>
                                            <div class="border-checkbox-section mt-1" ng-if="detail.has_exportable && detail.is_begin">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_begin" disabled>
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Số dư đầu kì</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td rowspan="<% detail.items.length + 1 %>" class="text-left v-align-middle"><% detail.exportable_code %></td>
                                        <td rowspan="<% detail.items.length + 1 %>" class="text-right v-align-middle"><% detail.contract_old_created_by %></td>
                                        <td rowspan="<% detail.items.length + 1 %>" class="text-right v-align-middle"><% detail.money_old %></td>
                                        <td colspan="5" style="padding: 0;"></td>
                                    </tr>
                                    <tr ng-repeat="item in detail.items">
                                        <td class="text-left v-align-middle"><% item.customer_new_name %></td>
                                        <td class="text-left v-align-middle">
                                            <% item.contract_new_code %>
                                            <div class="border-checkbox-section mt-1" ng-if="item.has_exportable && item.is_begin">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="item<% $index %>" ng-model="item.is_begin" disabled>
                                                    <label class="border-checkbox-label m-0" for="item<% $index %>">Số dư đầu kì</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-left v-align-middle"><% item.exportable_code || '_____' %></td>
                                        <td class="text-center v-align-middle"><% item.contract_new_created_by %></td>
                                        <td class="text-right v-align-middle"><% item.money_new %></td>
                                    </tr>
                                    <tr ng-repeat-end class="d-none"></tr>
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
