<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Năm</label>
                            <select class="form-control select2-dynamic year_id" ng-change="filterYears();" ng-model="form.year" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                    <% y.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng ban</label>
                            <select class="form-control select2-dynamic department_id" ng-model="form.department_id" ng-change="filterDepartment();" ng-disabled="isShow === 'edit' || isShow === 'show'">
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
                        <a class="nav-link <% (form.active_tab ==  0) ? 'active' : '' %>" data-toggle="tab" href="#employees" ng-click="form.active_tab = 0"
                           role="tab" aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>" ng-class="{'text-danger': tabHasError('employees')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('employees')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo nhân viên <span class="text-danger">(*)</span>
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
                                    <label class="border-checkbox-label m-0" for="expand">Xem chi tiết</label>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive basic-table" ng-if="!loading.search && departments && departments.length">
                            <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="space-normal" ng-class="{ 'head-col-1': form.expand }">STT</th>
                                        <th rowspan="2" class="space-normal" ng-class="{ 'head-col-2': form.expand }">Tháng
                                        </th>
                                        <th rowspan="2" class="space-normal" ng-class="{ 'head-col-3': form.expand }">Tỉnh/TP <span class="text-danger">(*)</span></th>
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
                                        <th class="v-align-middle text-left" colspan="3"><% form.department_name %> - <% form.calculateDSumTotalCustomers %> khách - <% form.calculateDSumTotalCustomerNews %> khách mới khai thác - <% form.calculateDSumTotalCustomerCommon %> khách hàng chung - <% form.calculateDSumTotalProvices %> thị trường <button class="btn btn-link" type="button" ng-click="form.addEmployees(0)" ng-if="form.departments.length == 0"><i class="fa fa-plus"></i> Thêm nhân viên mới</button></th>
                                        <th class="text-right"><% form.cal_d_sum_product_order_quantity | my_number %></th>
                                        <th class="text-right"><% form.cal_d_sum_product_order_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.cal_d_sum_service_order_quantity | my_number %></th>
                                        <th class="text-right"><% form.cal_d_sum_service_order_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.cal_d_sum_quantity_total | my_number %></th>
                                        <th class="text-right"><% form.cal_d_sum_quantity_value_total | my_number %></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(sk, s) in form.departments">
                                        <td rowspan="<% (form.expand) ? s.rowspan : 1 %>" class="v-align-middle text-center" ng-class="{ 'head-col-1': form.expand }"><b><% $index + 1 %></b></td>
                                        <td ng-class="{ 'head-col-2': form.expand }"></td>
                                        <td ng-class="{ 'head-col-3': form.expand }"></td>
                                        <td class="v-align-middle text-left" colspan="3"><b>
                                            <% s.fullname %> - <% s.calculateSumTotalCustomers %> khách - <% s.calculateSumTotalCustomerNews %> khách mới khai thác - <% s.calculateSumTotalProvices %> thị trường - <% s.calculateSumTotalCustomerCommon %> khách hàng chung</b> <button class="btn btn-link" type="button" ng-click="form.addEmployees(sk + 1)" ng-if="(sk + 1) == form.departments.length"><i class="fa fa-plus"></i> Thêm nhân viên mới</button>
                                            <button ng-if="s.flag != 1" class="btn btn-link text-danger" type="button"
                                            ng-click="form.removeEmployees(sk)" title="xóa dòng">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                        <td class="v-align-middle text-right"><b><% s.cal_sum_product_order_quantity | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% s.cal_sum_product_order_quantity_value | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% s.cal_sum_service_order_quantity | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% s.cal_sum_service_order_quantity_value | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% s.cal_sum_quantity_total | my_number %></b></td>
                                        <td class="v-align-middle text-right"><b><% s.cal_sum_quantity_value_total | my_number %></b></td>
                                    </tr>
                                    <tr ng-if="form.expand">
                                        <td class="p-0 border-none"></td>
                                        <td colspan="11" class="p-0 border-none"></td>
                                    </tr>
                                        <tr ng-if="form.expand" ng-repeat-start="(mk, m) in s.months">
                                            <td class="v-align-middle text-center col-bold head-col-2" rowspan="<% m.rowspan %>">
                                                Tháng <% m.month %> <div style="color:blue"> (<% m.calculateTotalCustomers %> khách) </div>
                                                <button ng-if="!s.employee_id"
                                                    class="btn btn-link text-danger" type="button"
                                                    ng-click="s.removeMonth(mk)" title="xóa dòng">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                            <td ng-if="m.provinces.length" colspan="8" class="p-0 border-none"></td>
                                            <td colspan="8" class="v-align-middle" ng-if="!m.provinces.length">
                                                <div class="d-flex justify-content-between mt-3">
                                                    <button class="btn btn-link" type="button" ng-click="m.addProvice()"
                                                        ng-disabled="isShow == 'show'">
                                                        <i class="fa fa-plus"></i> Thêm tỉnh thành
                                                    </button>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle text-right col-bold" rowspan="<% m.rowspan %>"><% m.cal_total_quantity_total == 0 ? '-' : (m.cal_total_quantity_total | my_number) %></td>
                                            <td class="v-align-middle text-right col-bold" rowspan="<% m.rowspan %>"><% m.cal_total_quantity_value_total == 0 ? '-' : (m.cal_total_quantity_value_total | my_number) %></td>
                                        </tr>

                                            <tr ng-if="form.expand" ng-repeat-start="(pk, p) in m.provinces">
                                                <td ng-if="s.employee_id" class="v-align-middle  head-col-3" rowspan="<% p.rowspan %>" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                                    <div class="input-group mb-0">
                                                        <select class="form-control select2-dynamic"
                                                            ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0]}"
                                                            ng-model="p.province_id" disabled>
                                                            <option value="">Chọn Tỉnh/TP</option>
                                                            <option ng-repeat="province in s_provinces"
                                                                    ng-selected="p.province_id == province.id"
                                                                    ng-value="province.id"><% province.name %>
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0] %></strong>
                                                    </span>
                                                </td>

                                                <td ng-if="!s.employee_id" class="v-align-middle  head-col-3" rowspan="<% p.rowspan %>" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                                    <div class="input-group mb-0">
                                                        <select class="form-control select2-dynamic" ng-disabled="isShow == 'show'"
                                                            ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0]}"
                                                            ng-model="p.province_id">
                                                            <option value="">Chọn Tỉnh/TP</option>
                                                            <option ng-repeat="province in s_provinces"
                                                                    ng-selected="p.province_id == province.id"
                                                                    ng-value="province.id"><% province.name %>
                                                            </option>
                                                        </select>
                                                        <button ng-if="(isShow != 'show')" class="btn btn-link text-danger" type="button"
                                                        ng-click="m.removeProvice(pk)" title="xóa dòng">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk + '.province_id'][0] %></strong>
                                                    </span>
                                                    <div ng-if="(isShow != 'show') && (pk + 1) == m.provinces.length" class="d-flex justify-content-between mt-3">
                                                            <button class="btn btn-link" type="button" ng-click="m.addProvice()" ng-disabled="isShow == 'show'">
                                                            <i class="fa fa-plus"></i> Thêm tỉnh thành
                                                            </button>
                                                    </div>
                                                </td>
                                                <td colspan="4" class="p-0 border-none"></td>
                                            </tr>
                                                <tr ng-if="form.expand && p.customers.length" ng-repeat="(ck, c) in p.customers">
                                                    <td ng-if="s.employee_id" class="v-align-middle" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <div class="input-group mb-0">
                                                            <input ng-if="!c.changeInput" type="text" class="form-control" placeholder="Khách hàng" value="<% c.customer_code %> - <% c.customer_name %>" disabled>
                                                            <input ng-if="c.changeInput" type="text" class="form-control" placeholder="Khách hàng mới" ng-model="c.customer_fullname" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id'][0]}" disabled ng-blur="onInputBlur(p, c)">
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id' ][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="!s.employee_id" class="v-align-middle" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <div class="input-group mb-0">
                                                            <input ng-if="!c.changeInput" type="text" class="form-control" placeholder="Khách hàng" value="<% c.customer_code %> - <% c.customer_name %>" disabled>
                                                            <span ng-if="!c.changeInput" class="input-group-btn">
                                                                <button class="btn btn-default" type="button" ng-click="setCurrent(c);addCustomers()" ng-disabled="!p.province_id">
                                                                    <i class="fa fa-search"></i>
                                                                </button>
                                                            </span>
                                                            <input ng-if="c.changeInput" type="text" class="form-control" placeholder="Khách hàng mới" ng-model="c.customer_fullname" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id'][0]}" ng-disabled="isShow == 'show'" ng-blur="onInputBlur(p, c)">
                                                            <button ng-if="(isShow != 'show')" ng-click="p.removeCustomer(ck)" class="btn btn-link text-danger" type="button" title="xóa dòng">
                                                                <i class="fa fa-minus"></i>
                                                            </button>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-3">
                                                            <div class="border-checkbox-section">
                                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                                    <input ng-if="(isShow != 'show') && (!c.changeInput)" class="border-checkbox" id="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>" type="checkbox" ng-model="c.changeInput" ng-change="c.changeCustomer()" >
                                                                    <label ng-if="(isShow != 'show') && (!c.changeInput)" class="border-checkbox-label color-black" for="change_input_<%sk%>_<%mk%>_<%pk%>_<%ck%>">Khách hàng mới</label>
                                                                </div>
                                                            </div>
                                                            <button ng-if="(isShow != 'show') && ((ck + 1) == p.customers.length)" class="btn btn-link" type="button" ng-click="p.addCustomer()">
                                                            <i class="fa fa-plus"></i> Thêm khách hàng
                                                            </button>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_id' ][0] %></strong>
                                                        </span>
                                                    </td>


                                                    <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <div class="input-group mb-0" ng-if="!c.changeInput">
                                                            <input type="text" class="form-control" placeholder="Liên hệ khách hàng" value="<% c.customer_contract %>" disabled>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_contract' ][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <div class="input-group mb-0" ng-if="!c.changeInput">
                                                            <input type="text" class="form-control" placeholder="Liên hệ khách hàng" value="<% c.customer_contract %>" disabled>
                                                            <span ng-if="c.type_code != 'Cá nhân'" class="input-group-btn">
                                                                <button class="btn btn-default" type="button"
                                                                ng-disabled="!c.customer_id"
                                                                ng-click="addCustomerContact(c.customer_id, c)">
                                                                    <i class="fa fa-search"></i>
                                                                </button>
                                                            </span>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.customer_contract' ][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.customerContract() %></td>

                                                    <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="SL báo giá hàng hóa" ng-model="c.product_order_quantity" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity'][0]}" disabled>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="SL báo giá hàng hóa" ng-model="c.product_order_quantity" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity'][0]}" ng-disabled="isShow == 'show'">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="GT báo giá hàng hóa" ng-model="c.product_order_quantity_value" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity_value'][0]}" disabled>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity_value'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="GT báo giá hàng hóa" ng-model="c.product_order_quantity_value" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity_value'][0]}" ng-disabled="isShow == 'show'">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.product_order_quantity_value'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="SL báo giá dịch vụ" ng-model="c.service_order_quantity" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity'][0]}" disabled>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="SL báo giá dịch vụ" ng-model="c.service_order_quantity" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity'][0]}" ng-disabled="isShow == 'show'">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td  ng-if="s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="GT báo giá dịch vụ" ng-model="c.service_order_quantity_value" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity_value'][0]}" disabled>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity_value'][0] %></strong>
                                                        </span>
                                                    </td>

                                                    <td  ng-if="!s.employee_id" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="GT báo giá dịch vụ" ng-model="c.service_order_quantity_value" ng-class="{'is-invalid': errors && errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity_value'][0]}" ng-disabled="isShow == 'show'">
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['departments.' + sk + '.months.' + mk + '.provinces.' + pk +  '.customers.' + ck + '.service_order_quantity_value'][0] %></strong>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr ng-if="form.expand && !p.customers.length">
                                                    <td class="v-align-middle">
                                                        <div class="input-group mb-0">
                                                        </div>
                                                        <div class="d-flex justify-content-end mt-3">
                                                            <button ng-if="(isShow != 'show')" class="btn btn-link" type="button" ng-click="p.addCustomer()">
                                                            <i class="fa fa-plus"></i> Thêm khách hàng
                                                            </button>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['months.' + mk + '.provinces.' + pk +  '.customers'][0] %></strong>
                                                        </span>
                                                    </td>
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
                                        <th class="space-normal" rowspan="2">Nhân viên</th>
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
                                        <th class="space-normal text-left"><% summary.department_name %></th>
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
                                    </tr>
                                        <tr ng-repeat-start="(mk, mt) in m.months">
                                        <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %></td>
                                            <td class="v-align-middle">Tháng <% mt.month %></td>
                                            <td class="v-align-middle text-right"><% mt.NumberCustomer == 0 ? '-' : (mt.NumberCustomer | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.product_order_quantity == 0 ? '-' : (mt.product_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.product_order_quantity_value == 0 ? '-' : (mt.product_order_quantity_value | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.service_order_quantity == 0 ? '-' : (mt.service_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.service_order_quantity_value == 0 ? '-' : (mt.service_order_quantity_value | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.total_order_quantity == 0 ? '-' : (mt.total_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.total_order_quantity_value == 0 ? '-' : (mt.total_order_quantity_value | my_number) %></td>
                                        </tr>
                                            <tr ng-if="form.expand_market_tab" ng-repeat-start="(ek, me) in mt.employee_ids">
                                                <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>. <% ek + 1 %></td>
                                                <td class="v-align-middle"><% me.fullname ? me.fullname : '-' %></td>
                                                <td class="v-align-middle text-right"><% me.NumberCustomer == 0 ? '-' : (me.NumberCustomer | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity == 0 ? '-' : (me.product_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity_value == 0 ? '-' : (me.product_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity == 0 ? '-' : (me.service_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity_value == 0 ? '-' : (me.service_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity == 0 ? '-' : (me.total_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity_value == 0 ? '-' : (me.total_order_quantity_value | my_number) %></td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                            </tbody>
                            </table>
                        </div>
                    </div>

                     {{-- Market month tab --}}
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
                                        <th class="space-normal" rowspan="2">Nhân viên</th>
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
                                        <th class="space-normal text-left"><% summary.department_name %></th>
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
                                        <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %></td>
                                            <td class="v-align-middle"><% mt.province_name %></td>
                                            <td class="v-align-middle text-right"><% mt.NumberCustomer == 0 ? '-' : (mt.NumberCustomer | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.product_order_quantity == 0 ? '-' : (mt.product_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.product_order_quantity_value == 0 ? '-' : (mt.product_order_quantity_value | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.service_order_quantity == 0 ? '-' : (mt.service_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.service_order_quantity_value == 0 ? '-' : (mt.service_order_quantity_value | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.total_order_quantity == 0 ? '-' : (mt.total_order_quantity | my_number) %></td>
                                            <td class="v-align-middle text-right"><% mt.total_order_quantity_value == 0 ? '-' : (mt.total_order_quantity_value | my_number) %></td>
                                        </tr>
                                            <tr ng-if="form.expand_market_tab_month" ng-repeat-start="(ek, me) in mt.employee_ids">
                                                <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %>.<% ek + 1 %></td>
                                                <td class="v-align-middle"><% me.fullname %></td>
                                                <td class="v-align-middle text-right"><% me.NumberCustomer == 0 ? '-' : (me.NumberCustomer | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity == 0 ? '-' : (me.product_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.product_order_quantity_value == 0 ? '-' : (me.product_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity == 0 ? '-' : (me.service_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.service_order_quantity_value == 0 ? '-' : (me.service_order_quantity_value | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity == 0 ? '-' : (me.total_order_quantity | my_number) %></td>
                                                <td class="v-align-middle text-right"><% me.total_order_quantity_value == 0 ? '-' : (me.total_order_quantity_value | my_number) %></td>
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
    <a href="{{ route('plan_market_department.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
