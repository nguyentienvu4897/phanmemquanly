<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex">
            {{-- <div class="ml-auto"> --}}
                Chi tiết
            {{-- </div> --}}
        </div>
        <div class="card-block">
            <div class="table-responsive">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th rowspan="2" style="width: 60px">STT</th>
                        <th rowspan="2" style="min-width: 350px">Tên dịch vụ</th>
                        <th rowspan="2">ĐVT</th>
                        <th rowspan="2">Số lượng</th>
                        <th rowspan="2" class="td-width-100">Đơn giá</th>
                        <th rowspan="2">Thành tiền</th>
                        <th colspan="<% show ? 2 : 3 %>">Chi tiết</th>
                        <th rowspan="2">Mã phí</th>
                        <th rowspan="2">Mã vụ việc</th>
                    </tr>
                    <tr>
                        <th class="td-width-200">Yêu cầu</th>
                        <th ng-if="!show">SL yêu cầu</th>
                        <th>SL hạch toán</th>
                    </tr>
                    </thead>
                    <tr ng-repeat-start="(index, detail) in form.details">
                        <td rowspan="<% detail.rowspan %>" class="text-center">
                            <% $index + 1 %>
                        </td>
                        <td rowspan="<% detail.rowspan %>" class="td-width-250">
                            <% detail.cost_name %>
                        </td>
                        <td rowspan="<% detail.rowspan %>">Gói</td>
                        <td rowspan="<% detail.rowspan %>">
                            <% detail.qty %>
                        </td>
                        <td class="td-width-100" rowspan="<% detail.rowspan %>">
                            <input class="form-control text-right" ng-model="detail.price" ng-disabled="show" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['details.'+ index +'.price'][0] %></strong>
                            </span>
                        </td>
                        <td rowspan="<% detail.rowspan %>" class="text-right"><% detail.amount | number %></td>
                        <td colspan="<% show ? 2 : 3 %>" class="p-0"></td>
                        <td rowspan="<% detail.rowspan %>" class="td-width-250">
                            <select class="form-control select2-dynamic cost_debt_id" ng-model="detail.cost_debt_id" ng-disabled="show" ng-change="detail.autoFillCostDebt(index)">
                                <option value="" ng-selected="!detail.cost_debt_id">Chọn</option>
                                <option ng-repeat="c in cost_debts" value="<% c.id %>" ng-selected="c.id == detail.cost_debt_id" >
                                    <% c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['details.'+ index +'.cost_debt_id'][0] %></strong>
                            </span>
                        </td>
                        <td rowspan="<% detail.rowspan %>" class="td-width-250">
                            <select class="form-control select2-dynamic work_id" ng-model="detail.work_id" ng-disabled="show" ng-change="detail.autoFillWork(index)">
                                <option value="" ng-selected="!detail.work_id">Chọn</option>
                                <option ng-repeat="c in works" value="<% c.id %>" ng-selected="c.id == detail.work_id">
                                    <% c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['details.'+ index +'.work_id'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    <tr ng-repeat="request in detail.requests">
                        <td class="v-align-middle td-width-200">
                            <div> <a target="_blank" href="/admin/orders/buy-service-request/<% request.buy_service_request_id %>/show"> <% request.buy_service_request_code %> </a></div>
                            <div><% request.buy_service_request.employee_create.info.fullname %> - <% request.buy_service_request.employee_create.info.department.code %></div>
                        </td>
                        <td class="v-align-middle text-right" ng-if="!show"><% request.request_qty | number %></td>
                        <td class="v-align-middle">
                            <input class="form-control text-right" ng-model="request.qty" ng-disabled="show" />
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr>
                        <th colspan="8" ng-if="form.details.length == 0">
                            Không có dữ liệu
                        </th>
                    </tr>
                    <tr>
                        <th colspan="4"></th>
                        <th>Thành tiền</td>
                        <th class="text-right"><% form.summary.amount | number %></td>
                    </tr>
                    <tr ng-if="form.has_vat == 1">
                        <th colspan="4"></th>
                        <th>VAT(%)
                            <input class="form-control text-right" ng-model="form.vat_percent" ng-disabled="show" />
                        </td>
                        <th class="text-right"><% form.summary.vat_cost | number %></td>
                    </tr>
                    <tr>
                        <th colspan="4"></th>
                        <th>Tổng thanh tiền</td>
                        <th class="text-right"><% form.summary.amount_after_vat | number %></td>
                    </tr>
                </table>
            </div>
            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['details']">
                <strong><% errors['details'][0] %></strong>
            </span>
        </div>
    </div>
</div>
