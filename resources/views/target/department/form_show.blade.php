<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Năm</label>
                            <select class="form-control select2-dynamic year_id" ng-model="form.year" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                    <% y.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['year'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng ban</label>
                            <input class="form-control select2-dynamic"
                                    ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="form.department_name"
                                />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['plan_department_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người lập</label>
                                <input class="form-control select2-dynamic"
                                    ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="created_by"
                                />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày lập</label>
                                <input class="form-control select2-dynamic"
                                    ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="created_time"
                                />
                            </div>
                        </div>
                        <div  class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Trạng thái</label>
                                <input class="form-control select2-dynamic" ng-model="form.status_value"
                                    ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="1"
                                />
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-block" ng-if="form.province && form.province.length">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist" ng-model="form.province">
                    <li class="nav-item">
                        <a class="nav-link <% (form.active_tab ==  0) ? 'active' : '' %>" data-toggle="tab" href="#employees" ng-click="form.active_tab = 0"
                           role="tab" aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>" ng-class="{'text-danger': tabHasError('employees')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('employees')" title="Vui lòng kiểm tra lại mục này"></i> Giao chỉ tiêu <span class="text-danger">(*)</span>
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
                    <div class="tab-pane p-0 active" id="employees">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && form.province && form.province.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="card-header d-flex justify-content-between">
                            <h4>Chi tiết</h4>
                        </div>
                        <div class="table-responsive basic-table">
                            <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                <thead>
                                    <tr>
                                        <th rowspan="3">STT</th>
                                        <th rowspan="3">Tỉnh/TP</th>
                                        <th rowspan="3">Nhân viên kinh doanh <span class="text-danger">(*)</span></th>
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
                                        <th rowspan="2"></th>
                                        <th rowspan="2" class="text-left">Tổng cộng</th>
                                        <th class="text-left">Chỉ tiêu giao</th>
                                        <th class="text-right"><% form.before_corporate_product_customer_number | my_number %></th>
                                        <th class="text-right"><% form.before_corporate_product_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.before_corporate_service_customer_number | my_number %></th>
                                        <th class="text-right"><% form.before_corporate_service_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.before_external_product_customer_number | my_number %></th>
                                        <th class="text-right"><% form.before_external_product_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.before_external_service_customer_number | my_number %></th>
                                        <th class="text-right"><% form.before_external_service_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.before_total_product_customer_number | my_number %></th>
                                        <th class="text-right"><% form.before_total_product_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.before_total_service_customer_number | my_number %></th>
                                        <th class="text-right"><% form.before_total_service_quantity_value | my_number %></th>
                                    </tr>
                                    <tr>
                                        <th class="text-left">Tổng giao nhân viên</th>
                                        <th class="text-right"><% form.corporate_product_customer_number | my_number %></th>
                                        <th class="text-right"><% form.corporate_product_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.corporate_service_customer_number | my_number %></th>
                                        <th class="text-right"><% form.corporate_service_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.external_product_customer_number | my_number %></th>
                                        <th class="text-right"><% form.external_product_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.external_service_customer_number | my_number %></th>
                                        <th class="text-right"><% form.external_service_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.total_product_customer_number | my_number %></th>
                                        <th class="text-right"><% form.total_product_quantity_value | my_number %></th>
                                        <th class="text-right"><% form.total_service_customer_number | my_number %></th>
                                        <th class="text-right"><% form.total_service_quantity_value | my_number %></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-if="form.province.length > 0" ng-repeat-start="(pk, p) in form.province">
                                        <td rowspan="<% p.rowspan %>" class="v-align-middle text-center"><b><% pk + 1 %></b></td>
                                        <td  rowspan="<% p.rowspan %>" class="v-align-middle text-center"><% p.province_name %>
                                        </td>
                                        <td colspan="15" class="p-0 border-none"></td>
                                    </tr>
                                        <tr>
                                            <td class="v-align-middle text-left">Chỉ tiêu giao</td>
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
                                            <td class="v-align-middle text-left"><b>Tổng giao nhân viên</b></td>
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
                                        <tr ng-repeat="(ek, e) in p.employee">
                                                <td class="v-align-middle">
                                                    <% (e.employee_code) ? e.employee_code + '-' + e.employee_name : e.fullname %>
                                                    <button type="button" class="btn btn-link btn-mini d-block product-note" title="" ng-click="addDataCustomers(e, p.province_id, e.corporate_product_customer_number, e.corporate_product_quantity_value, e.corporate_service_customer_number, e.corporate_service_quantity_value)"><i class="fa fa fa-exclamation-circle"></i> Xem danh sách khách hàng
                                                            </button>
                                                    </td>
                                            <td class="v-align-middle text-right">
                                                <% e.corporate_product_customer_number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.corporate_product_quantity_value %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.corporate_service_customer_number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.corporate_service_quantity_value %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.external_product_customer_number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.external_product_quantity_value %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.external_service_customer_number %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% e.external_service_quantity_value %>
                                            </td>
                                            <td class="v-align-middle text-right"><% e.total_product_customer_number  %></td>
                                            <td class="v-align-middle text-right"><% e.total_product_quantity_value  %></td>
                                            <td class="v-align-middle text-right"><% e.total_service_customer_number  %></td>
                                            <td class="v-align-middle text-right"><% e.total_service_quantity_value  %></td>
                                        </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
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
                                            <th>STT</th>
                                            <th>Nhân viên</th>
                                            <th>Tổng doanh số</th>
                                            <th>Tỉnh/TP</th>
                                            <th>Doanh số theo tỉnh</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th class="text-left"><% summary.name %></th>
                                            <th class="text-right"><% summary.total_value | my_number %></th>
                                            <th class="text-right"></th>
                                            <th class="text-right"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="(pk, p) in general_target.employee">
                                            <td rowspan="<% p.rowspan %>" class="v-align-middle text-center"><b><% pk + 1 %></b></td>
                                            <td  rowspan="<% p.rowspan %>" class="v-align-middle text-left"><% p.name %>
                                            </td>
                                            <td rowspan="<% p.rowspan %>"  class="v-align-middle text-right"> <% p.total_value ? p.total_value : '-'%></td>
                                            <td colspan="2" class="p-0 border-none"></td>
                                        </tr>
                                            <tr ng-repeat="(pdk, pd) in p.province">
                                                <td class="v-align-middle text-left"><% pd.name %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                   <% pd.total_value ? pd.total_value : '-'%>
                                                </td>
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
            <a href="{{ route('target_business_department.forApprover') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
    @else
        @if ($objects->canEdit())
        <a href="{{ route('target_business_department.edit', $objects->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('target_business_department.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    @endIf
</div>
