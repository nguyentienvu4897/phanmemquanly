<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Năm</label>
                    <select class="form-control select2-dynamic year_id" ng-change="filterYears();" ng-model="form.year" ng-disabled="isShow == 'edit' || isShow == 'show'">
                        <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                            <% y.name %>
                        </option>
                    </select>
                </div>
                </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng ban</label>
                            <select class="form-control select2-dynamic department_id" ng-model="form.department_id" ng-change="filterDepartment();" ng-disabled="isShow == 'edit' || isShow == 'show'">
                                <option value="<% d.department_id %>" ng-repeat="d in departments" ng-selected="form.department_id == d.department_id">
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
                        <a class="nav-link <% (form.active_tab ==  0) ? 'active' : '' %>" data-toggle="tab"
                            href="#employees" ng-click="form.active_tab = 0" role="tab"
                            aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>"
                            ng-class="{'text-danger': tabHasError('employees')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('employees')"
                                title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo nhân viên <span
                                class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#market" ng-click="market_tab()" role="tab"
                            aria-expanded="false" ng-class="{'text-danger': tabHasError('market')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('market')"
                                title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo thị trường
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
                        <div class="table-responsive basic-table">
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
                                        <input class="border-checkbox" type="checkbox" id="expand"
                                            ng-model="form.expand">
                                        <label class="border-checkbox-label m-0" for="expand">Show chi tiết</label>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-hover table-condensed table-bordered table-head-border"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="2" ng-class="{ 'head-col-1': form.expand }">STT
                                        </th>
                                        <th rowspan="2" ng-class="{ 'head-col-2': form.expand }">Tháng
                                        </th>
                                        <th rowspan="2" ng-class="{ 'head-col-3': form.expand }">Tỉnh/TP <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="td-width-300">Khách hàng <span
                                                class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="space-normal td-width-200">Người liên hệ</th>
                                        <th rowspan="2" class="space-normal td-width-150">Phân loại khách</th>
                                        <th rowspan="2" class="space-normal td-width-150">DS tiêu chuẩn quyết toán
                                        </th>
                                        <th colspan="2" class="space-normal">Hợp đồng hàng hóa</th>
                                        <th colspan="2" class="space-normal">Hợp đồng dịch vụ</th>
                                        <th colspan="2" class="space-normal">Tổng cộng</th>
                                    </tr>
                                    <tr>
                                        <th class="td-width-100">SL</th>
                                        <th class="td-width-150">DS tiêu chuẩn</th>
                                        <th class="td-width-100">SL</th>
                                        <th class="td-width-150">DS tiêu chuẩn</th>
                                        <th class="td-width-50">SL</th>
                                        <th class="td-width-100">DS tiêu chuẩn</th>
                                    </tr>
                                    <tr>
                                        <th ng-class="{ 'head-col-1': form.expand }"></th>
                                        <th ng-class="{ 'head-col-2': form.expand }"></th>
                                        <th ng-class="{ 'head-col-3': form.expand }"></th>
                                        <th colspan="3"><% form.department_name %> -
                                            <% form.calculateDSumTotalProvices %> thị trường -
                                            <% form.calculateEmployees %> nhân sự - <% form.calculateEmployeesNews %> nhân sự mới -
                                            <% form.calculateDSumTotalCustomers %> khách -
                                            <% form.calculateDSumTotalCustomerNews %> khách mới khai thác -
                                            <% form.calculateDSumTotalCustomerCommon %> khách hàng chung

                                            <button class="btn btn-link" type="button" ng-click="form.addSales(0)"
                                                ng-if="form.sales.length == 0"><i class="fa fa-plus"></i> Thêm
                                                nhân viên mới</button>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_settlement_standard_value == 0 ? '-' : (form.cal_d_sum_settlement_standard_value |my_number) %>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_order_quantity == 0 ? '-' : (form.cal_d_sum_order_quantity |my_number) %>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_standard_sale == 0 ? '-' : (form.cal_d_sum_standard_sale |my_number) %>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_service_quantity == 0 ? '-' : (form.cal_d_sum_service_quantity |my_number) %>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_service_standard_sale == 0 ? '-' : (form.cal_d_sum_service_standard_sale |my_number) %>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_quantity_total == 0 ? '-' : (form.cal_d_sum_quantity_total |my_number) %>
                                        </th>
                                        <th class="text-right"><% form.cal_d_sum_standard_value_total == 0 ? '-' : (form.cal_d_sum_standard_value_total |my_number) %>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(sk, s) in form.sales">
                                        <td rowspan="<% form.expand ? s.rowspan : 1 %>"
                                            class="v-align-middle text-center" ng-class="{ 'head-col-1': form.expand }">
                                            <b><% $index + 1 %></b>
                                        </td>
                                        <td ng-class="{ 'head-col-2': form.expand }"></td>
                                        <td ng-class="{ 'head-col-3': form.expand }"></td>
                                        <td class="v-align-middle text-left" colspan="3"><b>
                                                <% s.fullname %> -
                                                <% s.calculateSumTotalProvices %> thị trường -
                                                <% s.calculateSumTotalCustomers %> khách -
                                                <% s.calculateSumTotalCustomerNews %> khách mới khai thác -
                                                <% s.calculateSumTotalCustomerCommon %> khách hàng chung</b> <button
                                                class="btn btn-link" type="button"
                                                ng-click="form.addSales(sk + 1)"
                                                ng-if="(sk + 1) == form.sales.length"><i class="fa fa-plus"></i>
                                                Thêm nhân viên mới</button>
                                            <button ng-if="s.flag != 1" class="btn btn-link text-danger"
                                                type="button" ng-click="form.removeSales(sk)" title="xóa dòng">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_settlement_standard_value == 0 ? '-' : (s.cal_sum_employee_settlement_standard_value |my_number) %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_order_quantity == 0 ? '-' : (s.cal_sum_employee_order_quantity |my_number) %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_standard_sale == 0 ? '-' : (s.cal_sum_employee_standard_sale |my_number) %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_service_quantity == 0 ? '-' : (s.cal_sum_employee_service_quantity |my_number) %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_service_standard_sale == 0 ? '-' : (s.cal_sum_employee_service_standard_sale |my_number) %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_quantity_total == 0 ? '-' : (s.cal_sum_employee_quantity_total |my_number) %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <% s.cal_sum_employee_standard_value_total == 0 ? '-' : (s.cal_sum_employee_standard_value_total |my_number) %>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.expand" ng-repeat-start="(mk, m) in s.months">
                                        <td ng-if="s.employee_id" class="v-align-middle text-center col-bold head-col-2" rowspan="<% m.rowspan %>">
                                            Tháng <% m.month %> <div style="color: blue">(<% m.calculateTotalCustomers %> khách)</div>
                                        </td>
                                        <td ng-if="!s.employee_id" class="v-align-middle text-center col-bold head-col-2" rowspan="<% m.rowspan %>">
                                            Tháng <% m.month %> <div style="color: blue">(<% m.calculateTotalCustomers %> khách)</div>
                                            <button ng-if="(isShow != 'show')"
                                                    class="btn btn-link text-danger" type="button"
                                                    ng-click="s.removeMonth(mk)" title="xóa dòng">
                                                    <i class="fa fa-minus"></i>
                                            </button>
                                        </td>

                                        <td ng-if="m.provinces.length" colspan="9" class="p-0 border-none"></td>
                                        <td colspan="9" class="v-align-middle" ng-if="!m.provinces.length">
                                            <div class="d-flex justify-content-between mt-3">
                                                <button class="btn btn-link" type="button" ng-click="m.addProvice()"
                                                    ng-disabled="isShow == 'show'">
                                                    <i class="fa fa-plus"></i> Thêm tỉnh thành
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-right col-bold" rowspan="<% m.rowspan %>">
                                            <% m.cal_total_quantity == 0 ? '-' : (m.cal_total_quantity |my_number)  %>
                                        </td>
                                        <td class="text-right col-bold" rowspan="<% m.rowspan %>">
                                            <% m.cal_total_standard_value == 0 ? '-' : (m.cal_total_standard_value |my_number) %>
                                        </td>
                                    </tr>

                                    <tr ng-if="form.expand" ng-repeat-start="(pk, p) in m.provinces">
                                        <td ng-if="s.employee_id" class="v-align-middle  head-col-3" rowspan="<% p.rowspan %>" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                            <div class="input-group mb-0">
                                                <select class="form-control select2-dynamic"
                                                    ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0]}"
                                                    ng-model="p.province_id" disabled>
                                                    <option ng-selected="p.province_id == '' "  value="">Chọn Tỉnh/TP</option>
                                                    <option ng-repeat="province in s_provinces"
                                                        ng-selected="p.province_id == province.id"
                                                        ng-value="province.id"><% province.name %>
                                                    </option>
                                                </select>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="!s.employee_id" class="v-align-middle  head-col-3" rowspan="<% p.rowspan %>" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                            <div class="input-group mb-0">
                                                <select class="form-control select2-dynamic"
                                                    ng-disabled="isShow == 'show'"
                                                    ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0]}"
                                                    ng-model="p.province_id">
                                                    <option ng-selected="p.province_id == '' "  value="">Chọn Tỉnh/TP</option>
                                                    <option ng-repeat="province in s_provinces"
                                                        ng-selected="p.province_id == province.id"
                                                        ng-value="province.id"><% province.name %>
                                                    </option>
                                                </select>
                                                <button ng-if="(isShow != 'show')"
                                                    class="btn btn-link text-danger" type="button"
                                                    ng-click="m.removeProvice(pk)" title="xóa dòng">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0] %></strong>
                                            </span>
                                            <div ng-if="(isShow != 'show') && (pk + 1) == m.provinces.length"
                                                class="d-flex justify-content-between mt-3">
                                                <button class="btn btn-link" type="button" ng-click="m.addProvice()"
                                                    ng-disabled="isShow == 'show'">
                                                    <i class="fa fa-plus"></i> Thêm tỉnh thành
                                                </button>
                                            </div>
                                        </td>
                                        <td colspan="4" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-if="form.expand" ng-repeat="(ck, c) in p.customers">
                                        <td ng-if="s.employee_id" class="v-align-middle" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <div class="input-group mb-0">
                                                <input ng-if="!c.changeInput" type="text" class="form-control"
                                                    placeholder="Khách hàng"
                                                    value="<% c.customer_code %> - <% c.customer_name %>" disabled>
                                                <input ng-if="c.changeInput" type="text" class="form-control"
                                                    placeholder="Khách hàng mới" ng-model="c.customer_fullname"
                                                    ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id'][0]}"
                                                     ng-blur="onInputBlur(p, c)" disabled>
                                            </div>

                                            <div class="d-flex justify-content-between mt-3">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                            <input ng-if="(c.changeInput)"
                                                            class="border-checkbox"
                                                            id="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>" type="checkbox"
                                                            ng-model="c.is_manufacturer" ng-checked="c.is_manufacturer == 1">
                                                            <label ng-if="(c.changeInput)"
                                                            class="border-checkbox-label color-black"
                                                            for="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>">Khách hãng</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id' ][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="!s.employee_id" class="v-align-middle" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <div class="input-group mb-0">
                                                <input ng-if="!c.changeInput" type="text" class="form-control"
                                                    placeholder="Khách hàng"
                                                    value="<% c.customer_code %> - <% c.customer_name %>" disabled>
                                                <span ng-if="!c.changeInput" class="input-group-btn">
                                                    <button class="btn btn-default" type="button" ng-click="setCurrent(c);addCustomers()" ng-disabled="!p.province_id">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                                <input ng-if="c.changeInput" type="text" class="form-control"
                                                    placeholder="Khách hàng mới" ng-model="c.customer_fullname"
                                                    ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id'][0]}"
                                                    ng-disabled="isShow == 'show'" ng-blur="onInputBlur(p, c)">
                                                <button ng-if="(isShow != 'show')" ng-click="p.removeCustomer(ck)"
                                                    class="btn btn-link text-danger" type="button" title="xóa dòng">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <div class="d-flex justify-content-between mt-3">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input ng-if="(isShow != 'show') && (!c.changeInput)"
                                                            class="border-checkbox"
                                                            id="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>"
                                                            type="checkbox" ng-model="c.changeInput"
                                                            ng-change="c.changeCustomer()">
                                                        <label ng-if="(isShow != 'show') && (!c.changeInput)"
                                                            class="border-checkbox-label color-black"
                                                            for="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>">Khách hàng mới</label>
                                                        <input ng-if="(c.changeInput)"
                                                            class="border-checkbox"
                                                            id="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>" type="checkbox"
                                                            ng-model="c.is_manufacturer" ng-checked="c.is_manufacturer == 1">
                                                        <label ng-if="(c.changeInput)"
                                                            class="border-checkbox-label color-black"
                                                            for="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>">Khách hãng</label>
                                                    </div>
                                                </div>
                                                <button ng-if="(isShow != 'show') && ((ck + 1) == p.customers.length)"
                                                    class="btn btn-link" type="button" ng-click="p.addCustomer()">
                                                    <i class="fa fa-plus"></i> Thêm khách hàng
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id' ][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <div class="input-group mb-0" ng-if="!c.changeInput">
                                                <input type="text" class="form-control"
                                                    placeholder="Liên hệ khách hàng" value="<% c.customer_contact %>"
                                                    disabled>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + 'months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_contract' ][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <div class="input-group mb-0" ng-if="!c.changeInput">
                                                <input type="text" class="form-control"
                                                    placeholder="Liên hệ khách hàng" value="<% c.customer_contact %>"
                                                    disabled>
                                                <span ng-if="c.type_code != 'Cá nhân'" class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        ng-disabled="!c.customer_id"
                                                        ng-click="addCustomerContact(c.customer_id, c)">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + 'months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_contract' ][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.customerContract() %></td>


                                        <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" allow-decimal="false"
                                                maxlength="15" ng-model="c.settlement_standard_value"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.settlement_standard_value'][0]}" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.settlement_standard_value' ][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" allow-decimal="false"
                                                maxlength="15" ng-model="c.settlement_standard_value"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.settlement_standard_value'][0]}"
                                                ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.settlement_standard_value' ][0] %></strong>
                                            </span>
                                        </td>


                                        <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" ng-model="c.order_quantity"
                                                allow-decimal="false" maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.order_quantity'][0]}"
                                                disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.order_quantity'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" ng-model="c.order_quantity"
                                                allow-decimal="false" maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.order_quantity'][0]}"
                                                ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.order_quantity'][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" ng-model="c.standard_sale"
                                                allow-decimal="false" maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.standard_sale'][0]}"
                                                disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.standard_sale'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" ng-model="c.standard_sale"
                                                allow-decimal="false" maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.standard_sale'][0]}"
                                                ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.standard_sale'][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" ng-model="c.service_quantity"
                                                allow-decimal="false" maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_quantity'][0]}"
                                                disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_quantity'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text" ng-model="c.service_quantity"
                                                allow-decimal="false" maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_quantity'][0]}"
                                                ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_quantity'][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text"
                                                ng-model="c.service_standard_sale" allow-decimal="false"
                                                maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_standard_sale'][0]}"
                                                disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_standard_sale'][0] %></strong>
                                            </span>
                                        </td>

                                        <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                            <input class="form-control" type="text"
                                                ng-model="c.service_standard_sale" allow-decimal="false"
                                                maxlength="15"
                                                ng-class="{'is-invalid': errors && errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_standard_sale'][0]}"
                                                ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['sales.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_standard_sale'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-if="!p.customers.length">
                                        <td class="v-align-middle">
                                            <div class="input-group mb-0">
                                            </div>
                                            <div class="d-flex justify-content-end mt-3">
                                                <button ng-if="(isShow != 'show')" class="btn btn-link"
                                                    type="button" ng-click="p.addCustomer()">
                                                    <i class="fa fa-plus"></i> Thêm khách hàng
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id' ][0] %></strong>
                                            </span>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['months']">
                            <strong><% errors['sales'][0] %></strong>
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
                        <div class="table-responsive basic-table"
                            ng-if="!loading.search && markets && markets.length">
                            <table class="table table-hover table-condensed table-bordered table-head-border"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="space-normal"rowspan="3">STT</th>
                                        <th class="space-normal"rowspan="3">Tỉnh/TP</th>
                                        <th class="space-normal"rowspan="3">Chỉ tiêu</th>
                                        <th class="space-normal"rowspan="3">DS tiêu chuẩn quyết toán</th>
                                        <th class="space-normal" colspan="9">Tổng cộng</th>
                                        <th class="space-normal" colspan="6">Khách hãng</th>
                                        <th class="space-normal" colspan="6">Khách khác</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                        <th class="space-normal" colspan="3">Tổng cộng</th>
                                        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                    </tr>
                                    <tr>
                                        <th rowspan="2"></th>
                                        <th class="text-center" rowspan="2"><b><% summary.department_name %></b></th>
                                        <th class="text-left"><b>Chỉ tiêu giao</b></th>
                                        <th class="text-right"><b> <b>-</b></b></th>
                                        <th class="text-right">
                                            <b><% summary.target_product_customer_number == 0 ? '-' : (summary.target_product_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.target_product_quantity_value == 0 ? '-' : (summary.target_product_quantity_value|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.target_service_customer_number == 0 ? '-' : (summary.target_service_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.target_service_quantity_value == 0 ? '-' : (summary.target_service_quantity_value|my_number) %></b>
                                        </th>

                                        <th class="text-right">
                                            <b><% summary.target_total_customer_number == 0 ? '-' : (summary.target_total_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.target_total_quantity_value == 0 ? '-' : (summary.target_total_quantity_value|my_number) %></b>
                                        </th>

                                        <th class="text-right">
                                            <b><% summary.manufacturer_target_product_customer_number == 0 ? '-' : (summary.manufacturer_target_product_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_target_product_quantity_value == 0 ? '-' : (summary.manufacturer_target_product_quantity_value|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_target_service_customer_number == 0 ? '-' : (summary.manufacturer_target_service_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_target_service_quantity_value == 0 ? '-' : (summary.manufacturer_target_service_quantity_value|my_number) %></b>
                                        </th>

                                        <th class="text-right">
                                            <b><% summary.diffrent_target_product_customer_number == 0 ? '-' : (summary.diffrent_target_product_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_target_product_quantity_value == 0 ? '-' : (summary.diffrent_target_product_quantity_value|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_target_service_customer_number == 0 ? '-' : (summary.diffrent_target_service_customer_number|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b>-</b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_target_service_quantity_value == 0 ? '-' : (summary.diffrent_target_service_quantity_value|my_number) %></b>
                                        </th>
                                    </tr>

                                    <tr>
                                        <th class="text-left"><b>Tổng KH</b></th>
                                        <th class="text-right"><b> <b><% summary.settlement_standard_value == 0 ? '-' : (summary.settlement_standard_value|my_number) %></b></b></th>
                                        <th class="text-right">
                                            <b><% summary.product_number_customer == 0 ? '-' : (summary.product_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.order_quantity == 0 ? '-' : (summary.order_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.standard_sale == 0 ? '-' : (summary.standard_sale|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.service_number_customer == 0 ? '-' : (summary.service_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.service_quantity == 0 ? '-' : (summary.service_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.service_standard_sale == 0 ? '-' : (summary.service_standard_sale|my_number) %></b>
                                        </th>

                                        <th class="text-right">
                                            <b><% summary.total_number_customer == 0 ? '-' : (summary.total_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.total_quantity == 0 ? '-' : (summary.total_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.total_standard_value == 0 ? '-' : (summary.total_standard_value|my_number) %></b>
                                        </th>

                                        <th class="text-right">
                                            <b><% summary.manufacturer_number_customer == 0 ? '-' : (summary.manufacturer_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_order_quantity == 0 ? '-' : (summary.manufacturer_order_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_standard_sale == 0 ? '-' : (summary.manufacturer_standard_sale|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_service_number_customer == 0 ? '-' : (summary.manufacturer_service_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_service_quantity == 0 ? '-' : (summary.manufacturer_service_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.manufacturer_service_standard_sale == 0 ? '-' : (summary.manufacturer_service_standard_sale|my_number) %></b>
                                        </th>

                                        <th class="text-right">
                                            <b><% summary.diffrent_number_customer == 0 ? '-' : (summary.diffrent_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_order_quantity == 0 ? '-' : (summary.diffrent_order_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_standard_sale == 0 ? '-' : (summary.diffrent_standard_sale|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_service_number_customer == 0 ? '-' : (summary.diffrent_service_number_customer|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_service_quantity == 0 ? '-' : (summary.diffrent_service_quantity|my_number) %></b>
                                        </th>
                                        <th class="text-right">
                                            <b><% summary.diffrent_service_standard_sale == 0 ? '-' : (summary.diffrent_service_standard_sale|my_number) %></b>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(k, m) in markets">
                                    <td class="v-align-middle" rowspan="2"><b class=""><% k + 1 %></b></td>
                                        <td class="text-center" rowspan="2"><b><% m.province_name  %></b></td>
                                        <td class="text-left"><b>Chỉ tiêu giao</b></td>
                                        <td class="text-right"> <b>-</b></td>
                                        <td class="text-right">
                                            <b><% m.totals.target_product_customer_number == 0 ? '-' : (m.totals.target_product_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.target_product_quantity_value == 0 ? '-' : (m.totals.target_product_quantity_value|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.target_service_customer_number == 0 ? '-' : (m.totals.target_service_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.target_service_quantity_value == 0 ? '-' : (m.totals.target_service_quantity_value|my_number) %></b>
                                        </td>

                                        <td class="text-right">
                                            <b><% m.totals.target_total_customer_number == 0 ? '-' : (m.totals.target_total_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.target_total_quantity_value == 0 ? '-' : (m.totals.target_total_quantity_value|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.target_product_customer_number == 0 ? '-' : (m.manufacturer.target_product_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.target_product_quantity_value == 0 ? '-' : (m.manufacturer.target_product_quantity_value|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.target_service_customer_number == 0 ? '-' : (m.manufacturer.target_service_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.target_service_quantity_value == 0 ? '-' : (m.manufacturer.target_service_quantity_value|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.target_product_customer_number == 0 ? '-' : (m.diffrent.target_product_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.target_product_quantity_value == 0 ? '-' : (m.diffrent.target_product_quantity_value|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.target_service_customer_number == 0 ? '-' : (m.diffrent.target_service_customer_number|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b>-</b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.target_service_quantity_value == 0 ? '-' : (m.diffrent.target_service_quantity_value|my_number) %></b>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-left"><b>Tổng KH</b></td>
                                        <td class="text-right"> <b> <b><% m.totals.settlement_standard_value == 0 ? '-' : (m.totals.settlement_standard_value|my_number) %></b></b></td>
                                        <td class="text-right">
                                            <b><% m.productNumberCustomer == 0 ? '-' : (m.productNumberCustomer) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.order_quantity == 0 ? '-' : (m.totals.order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.standard_sale == 0 ? '-' : (m.totals.standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.serviceNumberCustomer == 0 ? '-' : (m.serviceNumberCustomer) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.service_quantity == 0 ? '-' : (m.totals.service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.service_standard_sale == 0 ? '-' : (m.totals.service_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totalNumberCustomer == 0 ? '-' : (m.totalNumberCustomer) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.total_quantity == 0 ? '-' : (m.totals.total_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.totals.total_standard_value == 0 ? '-' : (m.totals.total_standard_value|my_number) %></b>
                                        </td>


                                        <td class="text-right">
                                            <b><% m.manufacturerNumberCustomer == 0 ? '-' : m.manufacturerNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.manufacturer_order_quantity == 0 ? '-' : (m.manufacturer.manufacturer_order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.manufacturer_standard_sale == 0 ? '-' : (m.manufacturer.manufacturer_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturerServiceNumberCustomer == 0 ? '-' : m.manufacturerServiceNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.manufacturer_service_quantity == 0 ? '-' : (m.manufacturer.manufacturer_service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer.manufacturer_service_standard_sale == 0 ? '-' : (m.manufacturer.manufacturer_service_standard_sale|my_number) %></b>
                                        </td>

                                        <td class="text-right">
                                            <b><% m.diffrentNumberCustomer == 0 ? '-' : m.diffrentNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.diffrent_order_quantity == 0 ? '-' : (m.diffrent.diffrent_order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.diffrent_standard_sale == 0 ? '-' : (m.diffrent.diffrent_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrentServiceNumberCustomer == 0 ? '-' : m.diffrentServiceNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.diffrent_service_quantity == 0 ? '-' : (m.diffrent.diffrent_service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent.diffrent_service_standard_sale == 0 ? '-' : (m.diffrent.diffrent_service_standard_sale|my_number) %></b>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-start="(mk, mt) in m.months">
                                        <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %></td>
                                        <td class="v-align-middle text-center">Tháng <% mt.month %></td>
                                        <td class="v-align-middle text-center">-</td>
                                        <td class="text-right">
                                            <% mt.settlement_standard_value == 0 ? '-' : (mt.settlement_standard_value|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.productNumberCustomer == 0 ? '-' :  mt.productNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.order_quantity == 0 ? '-' : (mt.order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.standard_sale == 0 ? '-' : (mt.standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.serviceNumberCustomer == 0 ? '-' : mt.serviceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.service_quantity == 0 ? '-' : (mt.service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.service_standard_sale == 0 ? '-' : (mt.service_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.totalNumberCustomer == 0 ? '-' :  mt.totalNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.total_quantity == 0 ? '-' : (mt.total_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.total_standard_value == 0 ? '-' : (mt.total_standard_value|my_number) %>
                                        </td>

                                        <td class="text-right">
                                            <% mt.manufacturerNumberCustomer == 0 ? '-' : mt.manufacturerNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_order_quantity == 0 ? '-' : (mt.manufacturer_order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_standard_sale == 0 ? '-' : (mt.manufacturer_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturerServiceNumberCustomer == 0 ? '-' : mt.manufacturerServiceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_service_quantity == 0 ? '-' : (mt.manufacturer_service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_service_standard_sale == 0 ? '-' : (mt.manufacturer_service_standard_sale|my_number) %>
                                        </td>

                                        <td class="text-right">
                                            <% mt.diffrentNumberCustomer == 0 ? '-' : mt.diffrentNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_order_quantity == 0 ? '-' : (mt.diffrent_order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_standard_sale == 0 ? '-' : (mt.diffrent_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrentServiceNumberCustomer == 0 ? '-' : mt.diffrentServiceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_service_quantity == 0 ? '-' : (mt.diffrent_service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_service_standard_sale == 0 ? '-' : (mt.diffrent_service_standard_sale|my_number) %>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.expand_market_tab" ng-repeat-start="(ek, me) in mt.employee_ids">
                                        <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>. <% ek + 1 %></td>
                                        <td class="v-align-middle"><% me.fullname %></td>
                                        <td class="v-align-middle text-center">-</td>
                                        <td class="text-right">
                                            <% me.settlement_standard_value == 0 ? '-' : (me.settlement_standard_value|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.productNumberCustomer == 0 ? '-' :  me.productNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.order_quantity == 0 ? '-' : (me.order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.standard_sale == 0 ? '-' : (me.standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.serviceNumberCustomer == 0 ? '-' : me.serviceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.service_quantity == 0 ? '-' : (me.service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.service_standard_sale == 0 ? '-' : (me.service_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.totalNumberCustomer == 0 ? '-' :  me.totalNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.total_quantity == 0 ? '-' : (me.total_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.total_standard_value == 0 ? '-' : (me.total_standard_value|my_number) %>
                                        </td>

                                        <td class="text-right">
                                            <% me.manufacturerNumberCustomer == 0 ? '-' : me.manufacturerNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.manufacturer_order_quantity == 0 ? '-' : (me.manufacturer_order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.manufacturer_standard_sale == 0 ? '-' : (me.manufacturer_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.manufacturerServiceNumberCustomer == 0 ? '-' : me.manufacturerServiceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.manufacturer_service_quantity == 0 ? '-' : (me.manufacturer_service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.manufacturer_service_standard_sale == 0 ? '-' : (me.manufacturer_service_standard_sale|my_number) %>
                                        </td>

                                        <td class="text-right">
                                            <% me.diffrentNumberCustomer == 0 ? '-' : me.diffrentNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.diffrent_order_quantity == 0 ? '-' : (me.diffrent_order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.diffrent_standard_sale == 0 ? '-' : (me.diffrent_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.diffrentServiceNumberCustomer == 0 ? '-' : me.diffrentServiceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% me.diffrent_service_quantity == 0 ? '-' : (me.diffrent_service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% me.diffrent_service_standard_sale == 0 ? '-' : (me.diffrent_service_standard_sale|my_number) %>
                                        </td>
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
                                <div class="table-responsive basic-table"
                                    ng-if="!loading.search && markets && markets.length">
                                    <table class="table table-hover table-condensed table-bordered table-head-border"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="space-normal"rowspan="3">STT</th>
                                                <th class="space-normal"rowspan="3">Tháng</th>
                                                <th class="space-normal"rowspan="3">DS tiêu chuẩn quyết toán</th>
                                                <th class="space-normal" colspan="9">Tổng cộng</th>
                                                <th class="space-normal" colspan="6">Khách hãng</th>
                                                <th class="space-normal" colspan="6">Khách khác</th>
                                            </tr>
                                            <tr>
                                                <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                                <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                                <th class="space-normal" colspan="3">Tổng cộng</th>
                                                <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                                <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                                <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                                <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                            </tr>
                                            <tr>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center"><b></b></th>
                                                <th class="text-center"><b><% summary.department_name %></b></th>
                                                <th class="text-right"><b> <b><% summary.settlement_standard_value == 0 ? '-' : (summary.settlement_standard_value|my_number) %></b></b></th>
                                                <th class="text-right">
                                                    <b><% summary.product_number_customer == 0 ? '-' : (summary.product_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.order_quantity == 0 ? '-' : (summary.order_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.standard_sale == 0 ? '-' : (summary.standard_sale|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.service_number_customer == 0 ? '-' : (summary.service_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.service_quantity == 0 ? '-' : (summary.service_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.service_standard_sale == 0 ? '-' : (summary.service_standard_sale|my_number) %></b>
                                                </th>

                                                <th class="text-right">
                                                    <b><% summary.total_number_customer == 0 ? '-' : (summary.total_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.total_quantity == 0 ? '-' : (summary.total_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.total_standard_value == 0 ? '-' : (summary.total_standard_value|my_number) %></b>
                                                </th>

                                                <th class="text-right">
                                                    <b><% summary.manufacturer_number_customer == 0 ? '-' : (summary.manufacturer_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.manufacturer_order_quantity == 0 ? '-' : (summary.manufacturer_order_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.manufacturer_standard_sale == 0 ? '-' : (summary.manufacturer_standard_sale|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.manufacturer_service_number_customer == 0 ? '-' : (summary.manufacturer_service_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.manufacturer_service_quantity == 0 ? '-' : (summary.manufacturer_service_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.manufacturer_service_standard_sale == 0 ? '-' : (summary.manufacturer_service_standard_sale|my_number) %></b>
                                                </th>

                                                <th class="text-right">
                                                    <b><% summary.diffrent_number_customer == 0 ? '-' : (summary.diffrent_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.diffrent_order_quantity == 0 ? '-' : (summary.diffrent_order_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.diffrent_standard_sale == 0 ? '-' : (summary.diffrent_standard_sale|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.diffrent_service_number_customer == 0 ? '-' : (summary.diffrent_service_number_customer|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.diffrent_service_quantity == 0 ? '-' : (summary.diffrent_service_quantity|my_number) %></b>
                                                </th>
                                                <th class="text-right">
                                                    <b><% summary.diffrent_service_standard_sale == 0 ? '-' : (summary.diffrent_service_standard_sale|my_number) %></b>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat-start="(k, m) in markets">
                                                <td class="v-align-middle"><b><% $index + 1 %></b></td>
                                                <td class="v-align-middle"><b>Tháng <% m.month %></b></td>
                                                <td class="text-right">
                                                    <b><% m.settlement_standard_value == 0 ? '-' : (m.settlement_standard_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.cacularProductNumberCustomer == 0 ? '-' :  m.cacularProductNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.order_quantity == 0 ? '-' : (m.order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.standard_sale == 0 ? '-' : (m.standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.cacularServiceNumberCustomer == 0 ? '-' : m.cacularServiceNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.service_quantity == 0 ? '-' : (m.service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.service_standard_sale == 0 ? '-' : (m.service_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.cacularTotalNumberCustomer == 0 ? '-' :  m.cacularTotalNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.total_quantity == 0 ? '-' : (m.total_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.total_standard_value == 0 ? '-' : (m.total_standard_value|my_number) %></b>
                                                </td>


                                                <td class="text-right">
                                                    <b><% m.cacularManufacturerNumberCustomer == 0 ? '-' : m.cacularManufacturerNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer_order_quantity == 0 ? '-' : (m.manufacturer_order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer_standard_sale == 0 ? '-' : (m.manufacturer_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturerServiceNumberCustomer == 0 ? '-' : m.manufacturerServiceNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer_service_quantity == 0 ? '-' : (m.manufacturer_service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer_service_standard_sale == 0 ? '-' : (m.manufacturer_service_standard_sale|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b> <% m.cacularDiffrentNumberCustomer == 0 ? '-' : m.cacularDiffrentNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent_order_quantity == 0 ? '-' : (m.diffrent_order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent_standard_sale == 0 ? '-' : (m.diffrent_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b> <% m.cacularDiffrentServiceNumberCustomer == 0 ? '-' : m.cacularDiffrentServiceNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent_service_quantity == 0 ? '-' : (m.diffrent_service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent_service_standard_sale == 0 ? '-' : (m.diffrent_service_standard_sale|my_number) %></b>
                                                </td>
                                            </tr>
                                            <tr ng-repeat-start="(mk, mt) in m.provinces" style="color:blue">
                                                <td class="v-align-middle"><b><% k + 1 %>.<% mk + 1 %></b></td>
                                                <td class="v-align-middle"><b><% mt.province_name %></b></td>
                                                <td class="text-right">
                                                    <% mt.settlement_standard_value == 0 ? '-' : (mt.settlement_standard_value|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                <% mt.productNumberCustomer == 0 ? '-' :  mt.productNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.order_quantity == 0 ? '-' : (mt.order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.standard_sale == 0 ? '-' : (mt.standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.serviceNumberCustomer == 0 ? '-' : mt.serviceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.service_quantity == 0 ? '-' : (mt.service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.service_standard_sale == 0 ? '-' : (mt.service_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.totalNumberCustomer == 0 ? '-' :  mt.totalNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.total_quantity == 0 ? '-' : (mt.total_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.total_standard_value == 0 ? '-' : (mt.total_standard_value|my_number) %>
                                                </td>

                                                <td class="text-right">
                                                    <% mt.manufacturerNumberCustomer == 0 ? '-' : mt.manufacturerNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_order_quantity == 0 ? '-' : (mt.manufacturer_order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_standard_sale == 0 ? '-' : (mt.manufacturer_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturerServiceNumberCustomer == 0 ? '-' : mt.manufacturerServiceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_service_quantity == 0 ? '-' : (mt.manufacturer_service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_service_standard_sale == 0 ? '-' : (mt.manufacturer_service_standard_sale|my_number) %>
                                                </td>

                                                <td class="text-right">
                                                    <% mt.diffrentNumberCustomer == 0 ? '-' : mt.diffrentNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_order_quantity == 0 ? '-' : (mt.diffrent_order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_standard_sale == 0 ? '-' : (mt.diffrent_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrentServiceNumberCustomer == 0 ? '-' : mt.diffrentServiceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_service_quantity == 0 ? '-' : (mt.diffrent_service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_service_standard_sale == 0 ? '-' : (mt.diffrent_service_standard_sale|my_number) %>
                                                </td>
                                            </tr>
                                            <tr ng-if="form.expand_market_tab_month" ng-repeat-start="(ek, me) in mt.employee_ids">
                                                <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>. <% ek + 1 %></td>
                                                <td class="v-align-middle"><% me.fullname %></td>
                                                <td class="text-right">
                                                    <% me.settlement_standard_value == 0 ? '-' : (me.settlement_standard_value|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.productNumberCustomer == 0 ? '-' :  me.productNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.order_quantity == 0 ? '-' : (me.order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.standard_sale == 0 ? '-' : (me.standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                <% me.serviceNumberCustomer == 0 ? '-' : me.serviceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.service_quantity == 0 ? '-' : (me.service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.service_standard_sale == 0 ? '-' : (me.service_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                <% me.totalNumberCustomer == 0 ? '-' :  me.totalNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.total_quantity == 0 ? '-' : (me.total_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.total_standard_value == 0 ? '-' : (me.total_standard_value|my_number) %>
                                                </td>

                                                <td class="text-right">
                                                <% me.manufacturerNumberCustomer == 0 ? '-' : me.manufacturerNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.manufacturer_order_quantity == 0 ? '-' : (me.manufacturer_order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.manufacturer_standard_sale == 0 ? '-' : (me.manufacturer_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                <% me.manufacturerServiceNumberCustomer == 0 ? '-' : me.manufacturerServiceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.manufacturer_service_quantity == 0 ? '-' : (me.manufacturer_service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.manufacturer_service_standard_sale == 0 ? '-' : (me.manufacturer_service_standard_sale|my_number) %>
                                                </td>

                                                <td class="text-right">
                                                <% me.diffrentNumberCustomer == 0 ? '-' : me.diffrentNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.diffrent_order_quantity == 0 ? '-' : (me.diffrent_order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.diffrent_standard_sale == 0 ? '-' : (me.diffrent_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                <% me.diffrentServiceNumberCustomer == 0 ? '-' : me.diffrentServiceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.diffrent_service_quantity == 0 ? '-' : (me.diffrent_service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% me.diffrent_service_standard_sale == 0 ? '-' : (me.diffrent_service_standard_sale|my_number) %>
                                                </td>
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

@include('partials.modals.searchContact')
@include('partials.modals.searchCustomer')
@include('partials.modals.searchEmployee')
<hr>
<div ng-if="isShow != 'show'" class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(4)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('plan_sale_department.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
