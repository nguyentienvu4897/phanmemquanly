<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Năm</label>
                            <select class="form-control select2-dynamic year_id" ng-model="form.year" disabled>
                                <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                    <% y.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['year'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khối kinh doanh</label>
                            <select class="form-control select2 departmentGroup" multiple ng-model="form.group_id" ng-change="form.addDepartmentGroup(departmentGroup)" disabled>
                                <option value="<% d.id %>" ng-repeat="d in departmentGroup" ng-selected="arrayInclude(form.group_id, d.id)">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['group_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between"  ng-if="!(!loading.search && form.department_group && form.department_group.length)">
                <h4>Chi tiết</h4>
            </div>
             <div class="card-block" ng-if="!(!loading.search && form.department_group && form.department_group.length)">
                Chưa có dữ liệu
            </div>
            <div class="card-block" ng-if="form.department_group && form.department_group.length">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist" ng-model="form.department_group_id">
                    <li class="nav-item" ng-repeat="(dgk, dg) in form.department_group track by $index">
                        <a class="nav-link <% (form.active_tab ==  dgk) ? 'active' : '' %>" data-toggle="tab"
                            href="#tab<% dgk %>" ng-click="form.active_tab = 0" role="tab"
                            aria-expanded="<% (form.active_tab ==  dgk) ? 'true' : 'false' %>"
                            ng-class="{'text-danger': tabHasError('department_group_' + dgk)}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('department_group_' + dgk)"
                                title="Vui lòng kiểm tra lại mục này"></i>  <% dg.name %> <span
                                class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop" ng-click="general_targets()"
                           role="tab" aria-expanded="false">
                            <i class="fa fa-exclamation-circle"></i> Tổng hợp
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <div class="tab-pane p-0" ng-repeat="(dgk, dg) in form.department_group track by $index" id="tab<% dgk %>" ng-class="{'active': form.active_tab == dgk}">
                        <!-- <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && departments && departments.length)">
                            Chưa có dữ liệu
                        </div> -->
                        <div class="card-header d-flex">
                        </div>
                        <div class="card-block">
                            <div class="row form-row">
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Khu vực</label>
                                        <select class="form-control ng-select2" ng-model="dg.area_id" ng-change="dg.addProvinceGroup(areas)" multiple ng-disabled="isShow === 'edit' || isShow === 'show'" disabled>
                                            <option value="<% a.id %>" ng-repeat="a in areas" ng-selected="arrayInclude(dg.area_id, a.id)">
                                                <% a.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['department_group.' + dgk + '.area_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive basic-table">
                                <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th rowspan="3">STT</th>
                                            <th rowspan="3">Tỉnh/TP</th>
                                            <th rowspan="3">Phòng phụ trách</th>
                                            <th colspan="4">Khách hãng</th>
                                            <th colspan="4">Khách khác</th>
                                            <th colspan="4">Tổng cộng</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2">Hàng hóa</th>
                                            <th colspan="2">Dịch vụ</th>
                                            <th colspan="2">Hàng hóa</th>
                                            <th colspan="2">Dịch vụ</th>
                                            <th colspan="2">Hàng hóa</th>
                                            <th colspan="2">Dịch vụ</th>
                                        </tr>
                                        <tr>
                                            <th>SL Khách</th>
                                            <th class="space-normal td-width-150">Doanh số</th>
                                            <th>SL Khách</th>
                                            <th class="space-normal td-width-150">Doanh số</th>
                                            <th>SL Khách</th>
                                            <th class="space-normal td-width-150">Doanh số</th>
                                            <th>SL Khách</th>
                                            <th class="space-normal td-width-150">Doanh số</th>
                                            <th>SL Khách</th>
                                            <th class="space-normal td-width-150">Doanh số</th>
                                            <th>SL Khách</th>
                                            <th class="space-normal td-width-150">Doanh số</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th colspan="2" class="text-left">Tổng cộng</th>
                                            <th class="text-right"><% dg.corporate_product_customer_number | my_number %></th>
                                            <th class="text-right"><% dg.corporate_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% dg.corporate_service_customer_number | my_number %></th>
                                            <th class="text-right"><% dg.corporate_service_quantity_value | my_number %></th>
                                            <th class="text-right"><% dg.external_product_customer_number | my_number %></th>
                                            <th class="text-right"><% dg.external_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% dg.external_service_customer_number | my_number %></th>
                                            <th class="text-right"><% dg.external_service_quantity_value | my_number %></th>
                                            <th class="text-right"><% dg.total_product_customer_number | my_number %></th>
                                            <th class="text-right"><% dg.total_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% dg.total_service_customer_number | my_number %></th>
                                            <th class="text-right"><% dg.total_service_quantity_value | my_number %></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="(dk, d) in dg.departmentProvince">
                                            <td></td>
                                            <td colspan="2" class="text-left"><b><% d.name %></b></td>
                                            <td class="text-right"><% d.corporate_product_customer_number | my_number %></td>
                                            <td class="text-right"><% d.corporate_product_quantity_value | my_number %></td>
                                            <td class="text-right"><% d.corporate_service_customer_number | my_number %></td>
                                            <td class="text-right"><% d.corporate_service_quantity_value | my_number %></td>
                                            <td class="text-right"><% d.external_product_customer_number | my_number %></td>
                                            <td class="text-right"><% d.external_product_quantity_value | my_number %></td>
                                            <td class="text-right"><% d.external_service_customer_number | my_number %></td>
                                            <td class="text-right"><% d.external_service_quantity_value | my_number %></td>
                                            <td class="text-right"><% d.total_product_customer_number | my_number %></td>
                                            <td class="text-right"><% d.total_product_quantity_value | my_number %></td>
                                            <td class="text-right"><% d.total_service_customer_number | my_number %></td>
                                            <td class="text-right"><% d.total_service_quantity_value | my_number %></td>
                                        </tr>
                                        <tr ng-if="dg.province.length > 0" ng-repeat-start="(pk, p) in dg.province">
                                            <td rowspan="<% p.rowspan %>" class="v-align-middle text-center"><b><% pk + 1 %></b></td>
                                            <td  rowspan="<% p.rowspan %>" class="v-align-middle text-center"><% p.name %>
                                            </td>
                                            <td colspan="15" class="p-0 border-none"></td>
                                        </tr>
                                            <tr>
                                                <td class="v-align-middle text-left">Năm trước</td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_product_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_product_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_service_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_service_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_product_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_product_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_service_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_service_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_product_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_product_quantity_value | my_number %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_service_customer_number | my_number %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_service_quantity_value | my_number %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"><b>Tổng cộng</b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_product_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_product_quantity_value | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_service_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_service_quantity_value | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_product_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_product_quantity_value | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_service_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_service_quantity_value | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_product_customer_number | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_product_quantity_value | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_service_customer_number | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_service_quantity_value | my_number  %></b></td>
                                            </tr>
                                            <tr ng-repeat="(pdk, pd) in p.department">
                                                <td class="v-align-middle text-left"><% pd.name %>
                                                <button type="button" class="btn btn-link btn-mini d-block product-note" title="" ng-click="addDataCustomers(pd, p.id, pd.corporate_product_customer_number, pd.corporate_product_quantity_value, pd.corporate_service_customer_number, pd.corporate_service_quantity_value)"><i class="fa fa-exclamation-circle"></i> Xem danh sách khách hàng
                                                            </button>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['department_group.' + dgk + '.province.' + pk +  '.department.' + pdk + '.department_detail'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                   <% pd.corporate_product_customer_number ? pd.corporate_product_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.corporate_product_quantity_value ? pd.corporate_product_quantity_value : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.corporate_service_customer_number ? pd.corporate_service_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.corporate_service_quantity_value ? pd.corporate_service_quantity_value : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                   <% pd.external_product_customer_number ? pd.external_product_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.external_product_quantity_value ? pd.external_product_quantity_value : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.external_service_customer_number ? pd.external_service_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.external_service_quantity_value ? pd.external_service_quantity_value : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right"><% pd.total_product_customer_number  %></td>
                                                <td class="v-align-middle text-right"><% pd.total_product_quantity_value  %></td>
                                                <td class="v-align-middle text-right"><% pd.total_service_customer_number  %></td>
                                                <td class="v-align-middle text-right"><% pd.total_service_quantity_value  %></td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tong_hop">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && general_target)">
                            Chưa có dữ liệu
                        </div>
                        <div class="table-responsive basic-table" ng-if="!loading.search && general_target">
                            <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                            <thead>
                                        <tr>
                                            <th rowspan="3">STT</th>
                                            <th rowspan="3">Tỉnh/TP</th>
                                            <th rowspan="3">khối</th>
                                            <th colspan="4">Khách hãng</th>
                                            <th colspan="4">Khách khác</th>
                                            <th colspan="4">Tổng cộng</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2">Hàng hóa</th>
                                            <th colspan="2">Dịch vụ</th>
                                            <th colspan="2">Hàng hóa</th>
                                            <th colspan="2">Dịch vụ</th>
                                            <th colspan="2">Hàng hóa</th>
                                            <th colspan="2">Dịch vụ</th>
                                        </tr>
                                        <tr>
                                            <th>SL Khách</th>
                                            <th>Doanh số</th>
                                            <th>SL Khách</th>
                                            <th>Doanh số</th>
                                            <th>SL Khách</th>
                                            <th>Doanh số</th>
                                            <th>SL Khách</th>
                                            <th>Doanh số</th>
                                            <th>SL Khách</th>
                                            <th>Doanh số</th>
                                            <th>SL Khách</th>
                                            <th>Doanh số</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th colspan="2" class="text-left">Tổng cộng</th>
                                            <th class="text-right"><% summary.corporate_product_customer_number | my_number %></th>
                                            <th class="text-right"><% summary.corporate_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% summary.corporate_service_customer_number | my_number %></th>
                                            <th class="text-right"><% summary.corporate_service_quantity_value | my_number %></th>
                                            <th class="text-right"><% summary.external_product_customer_number | my_number %></th>
                                            <th class="text-right"><% summary.external_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% summary.external_service_customer_number | my_number %></th>
                                            <th class="text-right"><% summary.external_service_quantity_value | my_number %></th>
                                            <th class="text-right"><% summary.total_product_customer_number | my_number %></th>
                                            <th class="text-right"><% summary.total_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% summary.total_service_customer_number | my_number %></th>
                                            <th class="text-right"><% summary.total_service_quantity_value | my_number %></th>
                                        </tr>
                                        <tr ng-repeat="(dk, d) in general_target.department">
                                            <th></th>
                                            <th colspan="2" class="text-left"><% d.name %></th>
                                            <th class="text-right"><% d.corporate_product_customer_number | my_number %></th>
                                            <th class="text-right"><% d.corporate_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% d.corporate_service_customer_number | my_number %></th>
                                            <th class="text-right"><% d.corporate_service_quantity_value | my_number %></th>
                                            <th class="text-right"><% d.external_product_customer_number | my_number %></th>
                                            <th class="text-right"><% d.external_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% d.external_service_customer_number | my_number %></th>
                                            <th class="text-right"><% d.external_service_quantity_value | my_number %></th>
                                            <th class="text-right"><% d.total_product_customer_number | my_number %></th>
                                            <th class="text-right"><% d.total_product_quantity_value | my_number %></th>
                                            <th class="text-right"><% d.total_service_customer_number | my_number %></th>
                                            <th class="text-right"><% d.total_service_quantity_value | my_number %></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="(pk, p) in general_target.province">
                                            <td rowspan="<% p.rowspan %>" class="v-align-middle text-center"><b><% pk + 1 %></b></td>
                                            <td  rowspan="<% p.rowspan %>" class="v-align-middle text-center"><% p.name %>
                                            </td>
                                            <td colspan="15" class="p-0 border-none"></td>
                                        </tr>
                                            <tr>
                                                <td class="v-align-middle text-left">Năm trước</td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_product_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_product_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_service_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_corporate_service_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_product_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_product_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_service_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_external_service_quantity_value | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_product_customer_number | my_number  %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_product_quantity_value | my_number %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_service_customer_number | my_number %></td>
                                                <td class="v-align-middle text-right"><% p.before_total_service_quantity_value | my_number %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"><b>Tổng cộng</b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_product_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_product_quantity_value | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_service_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.corporate_service_quantity_value | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_product_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_product_quantity_value | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_service_customer_number | my_number  %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.external_service_quantity_value | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_product_customer_number | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_product_quantity_value | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_service_customer_number | my_number %></b></td>
                                                <td class="v-align-middle text-right"><b><% p.total_service_quantity_value | my_number  %></b></td>
                                            </tr>
                                            <tr ng-repeat="(pdk, pd) in p.department">
                                                <td class="v-align-middle text-left"><% pd.name %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                   <% pd.corporate_product_customer_number ? pd.corporate_product_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.corporate_product_quantity_value ? pd.corporate_product_quantity_value : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.corporate_service_customer_number ? pd.corporate_service_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.corporate_service_quantity_value ? pd.corporate_service_quantity_value : '-'%>
                                                </td>

                                                <td class="v-align-middle text-right">
                                                   <% pd.external_product_customer_number ? pd.external_product_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.external_product_quantity_value ? pd.external_product_quantity_value : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.external_service_customer_number ? pd.external_service_customer_number : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% pd.external_service_quantity_value ? pd.external_service_quantity_value : '-'%>
                                                </td>
                                                <td class="v-align-middle text-right"><% pd.total_product_customer_number  %></td>
                                                <td class="v-align-middle text-right"><% pd.total_product_quantity_value  %></td>
                                                <td class="v-align-middle text-right"><% pd.total_service_customer_number  %></td>
                                                <td class="v-align-middle text-right"><% pd.total_service_quantity_value  %></td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @if ($objects->canApprove())
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <label>Ghi chú</label>
                    <textarea class="form-control" rows="3" ng-model="form.note"></textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                        <strong><% errors.note[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @else
        <div class="card" ng-if="form.note">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group" ng-if="form.note">
                    <label>BGĐ duyệt</label>
                    <textarea class="form-control" rows="3" ng-model="form.note" disabled></textarea>
                </div>
            </div>
        </div>
        @endIf
    </div>
</div>
@include('partials.modals.searchCustomer')
@include('partials.modals.searchEmployee')
@include('partials.modals.searchContact')
<hr>
<div class="text-right">
    @if ($objects->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                Không duyệt
            </button>
            <a href="{{ route('target_business_company.forApprover') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
    @else
        @if ($objects->canEdit())
        <a href="{{ route('target_business_company.edit', $objects->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('target_business_company.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    @endIf
</div>
