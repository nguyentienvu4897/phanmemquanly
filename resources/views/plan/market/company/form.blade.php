<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Năm</label>
                            <select class="form-control select2-dynamic year_id" ng-change="filterDepartment();" ng-model="form.year" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                    <% y.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng ban</label>
                            <select class="form-control select2 department_id" multiple ng-model="form.department_id" ng-change="filterDepartment();" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                <option value="<% d.department_id %>" ng-repeat="d in departments"ng-selected="arrayInclude(form.department_id, d.department_id)">
                                    <% d.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link <% (form.active_tab ==  0) ? 'active' : '' %>" data-toggle="tab" href="#employees" ng-click="form.active_tab = 0"
                           role="tab" aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>" ng-class="{'text-danger': tabHasError('employees')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('employees')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo phòng<span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#market" ng-click="market_tab()"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('market')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('market')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo thị trường
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#market_month" ng-click="market_tab_month()"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('market_month')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('market_month')" title="Vui lòng kiểm tra lại mục này"></i> Xem chi tiết theo tháng
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <div class="tab-pane p-0 active" id="employees">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && departments && departments.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="card-header d-flex justify-content-between">
                            <h4>Chi tiết</h4>
                            <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                                    <label class="border-checkbox-label m-0" for="expand">Show chi tiết</label>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive basic-table" ng-if="!loading.search && departments && departments.length">
                            <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="2" ng-class="{ 'head-col-1': form.expand }">STT</th>
                                        <th rowspan="2" ng-class="{ 'head-col-2': form.expand }">Tháng
                                        </th>
                                        <th rowspan="2" ng-class="{ 'head-col-3': form.expand }">Tỉnh/TP <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="td-width-200">Khách hàng <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="td-width-150">Người liên hệ</th>
                                        <th rowspan="2" class="td-width-150">Phân loại khách</th>
                                        <th colspan="2" class="space-normal">Báo giá hàng hóa</th>
                                        <th colspan="2" class="space-normal">Báo giá dịch vụ</th>
                                        <th colspan="2" class="space-normal">Tổng cộng</th>
                                    </tr>
                                    <tr>
                                        <th class="td-width-50">SL</th>
                                        <th class="td-width-100">Giá Trị</th>
                                        <th class="td-width-50">SL</th>
                                        <th class="td-width-100">Giá Trị</th>
                                        <th class="td-width-50">SL</th>
                                        <th class="td-width-100">Giá Trị</th>
                                    </tr>
                                    <tr>
                                        <th ng-class="{ 'head-col-1': form.expand }"></th>
                                        <th ng-class="{ 'head-col-2': form.expand }"></th>
                                        <th ng-class="{ 'head-col-3': form.expand }"></th>
                                        <th colspan="3"> Tổng cộng - <% form.total_number_employee %> nhân sự - <% form.total_number_employee_new %> nhân sự mới - <% form.number_province %> thị trường - <% form.sum_total_number_customer %> khách - <% form.sum_total_number_customer_new %> khách mới khai thác - <% form.sum_total_number_customer_common %> khách chung </th>
                                        <th class="text-right"><% form.sum_product_order_quantity | my_number %></th>
                                        <th class="text-right"><% form.sum_product_order_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.sum_service_order_quantity | my_number %></th>
                                        <th class="text-right"><% form.sum_service_order_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.sum_quantity_total | my_number %></th>
                                        <th class="text-right"><% form.sum_quantity_value_total | my_number %></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(ck, c) in form.departments">
                                        <td class="v-align-middle text-center" ng-class="{ 'head-col-1': form.expand }"><b><% ck + 1 %></b></td>
                                        <td ng-class="{ 'head-col-2': form.expand }"></td>
                                        <td ng-class="{ 'head-col-3': form.expand }"></td>
                                        <td  class="v-align-middle text-leff" colspan="3"><b>
                                            <% c.department.name %> - <% c.number_employee_old + c.number_employee_new %> nhân sự - <% c.number_employee_new %> nhân sự mới  - <% c.number_province %> thị trường - <% c.sum_number_customer %> khách - <% c.sum_number_customer_new %> khách mới khai thác - <% c.sum_number_customer_common %> khách hàng chung</b>
                                        </td>
                                        <td class="v-align-middle text-right"><b><% c.product_order_quantity | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% c.product_order_quantity_value | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% c.service_order_quantity | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% c.service_order_quantity_value | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% c.total_order_quantity | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% c.total_order_quantity_value | my_number %></b></td>
                                    </tr>
                                        <tr ng-if="form.expand">
                                            <td colspan="12" class="p-0 border-none"></td>
                                        </tr>
                                            <tr ng-if="form.expand" ng-repeat-start="(mk, m) in c.months">
                                                <td class="v-align-middle text-center col-bold head-col-1" rowspan="<% m.rowspan %>"><b><% ck + 1 %>.<% mk + 1 %></b></td>
                                                <td class="v-align-middle text-center col-bold head-col-2" rowspan="<% m.rowspan %>">
                                                    Tháng <% m.month %> <div style="color: blue;"> (<% m.calculateTotalCustomers %> khách) </div>
                                                </td>
                                                <td colspan="8" class="p-0 border-none"></td>
                                                <td class="v-align-middle text-right col-bold" rowspan="<% m.rowspan %>"><% m.cal_total_quantity_total | my_number %></td>
                                                <td class="v-align-middle text-right col-bold" rowspan="<% m.rowspan %>"><% m.cal_total_quantity_value_total | my_number %></td>
                                            </tr>

                                                <tr ng-if="form.expand" ng-repeat-start="(pk, p) in m.provinces">
                                                    <td class="v-align-middle head-col-3" rowspan="<% p.rowspan %>"  ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                                        <% p.province.name %>
                                                    </td>
                                                    <td colspan="4" class="p-0 border-none"></td>
                                                </tr>
                                                    <tr ng-if="form.expand" ng-repeat="(ck, c) in p.customers">
                                                        <td class="v-align-middle" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                            <% (c.customer_code) ? c.customer_code + '-' + c.customer_name : c.customer_name %>
                                                            <button type="button" class="btn btn-link btn-mini d-block product-note" title="" ng-click="openPlanDetail(c.market_employee_plan_customer_id)"><i class="fa fa-pencil"></i> Chỉnh sửa kế hoạch
                                                            </button>
                                                        </td>
                                                        <td ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                            <% c.customer_contract %>
                                                        </td>
                                                        <td ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.customerContract() %></td>
                                                        <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                            <% c.product_order_quantity %>
                                                        </td>
                                                        <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                            <% c.product_order_quantity_value %>
                                                        </td>
                                                        <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                            <% c.service_order_quantity %>
                                                        </td>
                                                        <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                            <% c.service_order_quantity_value %>
                                                        </td>
                                                    </tr>
                                                <tr ng-repeat-end></tr>
                                            <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['months']">
                            <strong><% errors['departments'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="market">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && markets && markets.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="card-header d-flex justify-content-between">
                            <div></div>
                            <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="expand_market_tab"
                                        ng-model="form.expand_market_tab">
                                    <label class="border-checkbox-label m-0" for="expand_market_tab">Show chi tiết</label>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive basic-table" ng-if="!loading.search && markets && markets.length">
                            <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="space-normal" rowspan="2">STT</th>
                                        <th class="space-normal" rowspan="2">Tỉnh/TP</th>
                                        <th class="space-normal" rowspan="2">SL khách</th>
                                        <th class="space-normal" colspan="2">Báo giá hàng hóa</th>
                                        <th class="space-normal" colspan="2">Báo giá dịch vụ</th>
                                        <th class="space-normal" colspan="2">Tổng cộng</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá trị</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá Trị</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá Trị</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal text-left">I</th>
                                        <th class="space-normal text-left">Công ty</th>
                                        <th class="space-normal text-right"><% summary.customer_names_total | my_number %></th>
                                        <th class="space-normal text-right"><% summary.product_order_quantity | my_number %></th>
                                        <th class="space-normal text-right"><% summary.product_order_quantity_value | my_number %></th>
                                        <th class="space-normal text-right"><% summary.service_order_quantity | my_number %></th>
                                        <th class="space-normal text-right"><% summary.service_order_quantity_value | my_number %></th>
                                        <th class="space-normal text-right"><% summary.total_order_quantity | my_number %></th>
                                        <th class="space-normal text-right"><% summary.total_order_quantity_value | my_number %></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(k, m) in markets">
                                        <td class="v-align-middle"><b><% $index + 1 %></b></td>
                                        <td class="v-align-middle"><b><% m.province_name %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.NumberCustomer == 0 ? '-' : (m.NumberCustomer | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.product_order_quantity == 0 ? '-' : (m.product_order_quantity | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.product_order_quantity_value == 0 ? '-' : (m.product_order_quantity_value | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.service_order_quantity == 0 ? '-' : (m.service_order_quantity | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.service_order_quantity_value == 0 ? '-' : (m.service_order_quantity_value | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.total_order_quantity == 0 ? '-' : (m.total_order_quantity | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.total_order_quantity_value == 0 ? '-' : (m.total_order_quantity_value | my_number) %></b></td>
                                        <tr ng-repeat-start="(mk, mt) in m.months">
                                            <td class="v-align-middle"><b><% k + 1 %>.<% mk + 1 %></td>
                                            <td class="v-align-middle"><b>Tháng <% mt.month %></b></td>
                                            <td class="v-align-middle text-right"><% mt.NumberCustomer == 0 ? '-' : (mt.NumberCustomer | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.product_order_quantity == 0 ? '-' : (mt.product_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.product_order_quantity_value == 0 ? '-' : (mt.product_order_quantity_value | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.service_order_quantity == 0 ? '-' : (mt.service_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.service_order_quantity_value == 0 ? '-' : (mt.service_order_quantity_value | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.total_order_quantity == 0 ? '-' : (mt.total_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.total_order_quantity_value == 0 ? '-' : (mt.total_order_quantity_value | my_number) %></td>
                                        </tr>
                                            <tr ng-if="form.expand_market_tab" ng-repeat-start="(ek, me) in mt.department_ids">
                                                <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>. <% ek + 1 %></td>
                                                <td class="v-align-middle"><% me.fullname %></td>
                                                <td class="v-align-middle text-right"><% me.NumberCustomer == 0 ? '-' : (me.NumberCustomer | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity == 0 ? '-' : (me.product_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity_value == 0 ? '-' : (me.product_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity == 0 ? '-' : (me.service_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity_value == 0 ? '-' : (me.service_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity == 0 ? '-' : (me.total_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity_value== 0 ? '-' : (me.total_order_quantity_value | my_number)  %></td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                            </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="market_month">
                          <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && markets && markets.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="card-header d-flex justify-content-between">
                            <div></div>
                            <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="expand_market_tab_month"
                                        ng-model="form.expand_market_tab_month">
                                    <label class="border-checkbox-label m-0" for="expand_market_tab_month">Show chi tiết</label>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive basic-table" ng-if="!loading.search && markets && markets.length">
                            <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="space-normal" rowspan="2">STT</th>
                                        <th class="space-normal" rowspan="2">Tỉnh/TP</th>
                                        <th class="space-normal" rowspan="2">SL khách</th>
                                        <th class="space-normal" colspan="2">Báo giá hàng hóa</th>
                                        <th class="space-normal" colspan="2">Báo giá dịch vụ</th>
                                        <th class="space-normal" colspan="2">Tổng cộng</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá trị</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá Trị</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá Trị</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal text-left">I</th>
                                        <th class="space-normal text-left">Công ty</th>
                                        <th class="space-normal text-right"><% summary.customer_names_total | my_number %></th>
                                        <th class="space-normal text-right"><% summary.product_order_quantity | my_number %></th>
                                        <th class="space-normal text-right"><% summary.product_order_quantity_value | my_number %></th>
                                        <th class="space-normal text-right"><% summary.service_order_quantity | my_number %></th>
                                        <th class="space-normal text-right"><% summary.service_order_quantity_value | my_number %></th>
                                        <th class="space-normal text-right"><% summary.total_order_quantity | my_number %></th>
                                        <th class="space-normal text-right"><% summary.total_order_quantity_value | my_number %></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(k, m) in markets">
                                        <td class="v-align-middle"><b><% $index + 1 %></b></td>
                                        <td class="v-align-middle"><b>Tháng <% m.month %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.NumberCustomer == 0 ? '-' : (m.NumberCustomer | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.product_order_quantity == 0 ? '-' : (m.product_order_quantity | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.product_order_quantity_value == 0 ? '-' : (m.product_order_quantity_value | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.service_order_quantity == 0 ? '-' : (m.service_order_quantity | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.service_order_quantity_value == 0 ? '-' : (m.service_order_quantity_value | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.total_order_quantity == 0 ? '-' : (m.total_order_quantity | my_number) %></b></td>
                                        <td class="v-align-middle text-right"><b><% m.total_order_quantity_value == 0 ? '-' : (m.total_order_quantity_value | my_number) %></b></td>
                                    </tr>
                                        <tr ng-repeat-start="(mk, mt) in m.provinces">
                                            <td class="v-align-middle"><b><% k + 1 %>.<% mk + 1 %></td>
                                            <td class="v-align-middle"><b><% mt.province_name %></b></td>
                                            <td class="v-align-middle text-right"><% mt.NumberCustomer == 0 ? '-' : (mt.NumberCustomer | my_number) %></td>
                                              <td class="v-align-middle text-right"><% mt.product_order_quantity == 0 ? '-' : (mt.product_order_quantity | my_number) %></td>
                                              <td class="v-align-middle text-right"><% mt.product_order_quantity_value == 0 ? '-' : (mt.product_order_quantity_value | my_number) %></td>
                                              <td class="v-align-middle text-right"><% mt.service_order_quantity == 0 ? '-' : (mt.service_order_quantity | my_number) %></td>
                                              <td class="v-align-middle text-right"><% mt.service_order_quantity_value == 0 ? '-' : (mt.service_order_quantity_value | my_number) %></td>
                                              <td class="v-align-middle text-right"><% mt.total_order_quantity == 0 ? '-' : (mt.total_order_quantity | my_number) %></td>
                                              <td class="v-align-middle text-right"><% mt.total_order_quantity_value == 0 ? '-' : (mt.total_order_quantity_value | my_number) %></td>
                                        </tr>
                                            <tr ng-if="form.expand_market_tab_month" ng-repeat-start="(ek, me) in mt.department_ids">
                                                <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>.<% ek + 1 %></td>
                                                <td class="v-align-middle"><% me.fullname %></td>
                                                <td class="v-align-middle text-right"><% me.NumberCustomer == 0 ? '-' : (me.NumberCustomer | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity == 0 ? '-' : (me.product_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity_value == 0 ? '-' : (me.product_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity == 0 ? '-' : (me.service_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity_value == 0 ? '-' : (me.service_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity == 0 ? '-' : (me.total_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity_value== 0 ? '-' : (me.total_order_quantity_value | my_number)  %></td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.modals.searchCustomer')
@include('partials.modals.searchEmployee')
@include('partials.modals.searchContact')
<hr>
<div ng-if="isShow != 'show'" class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    @can('Lập kế hoạch phát triển thị trường công ty')
        @can('Duyệt kế hoạch phát triển thị trường công ty')
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Lưu & Duyệt
            </button>
        @else
            <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi
            </button>
        @endcan
    @endcan
    <a href="{{ route('plan_market_company.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
