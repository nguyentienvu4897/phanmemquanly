
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng ban</label>
                            <select class="form-control select2-dynamic department_id" ng-model="form.department_id" ng-change="filterDepartment();" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                <option value="<% d.department_id %>" ng-repeat="d in departments" ng-selected="form.department_id == d.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['department_in_charge_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                </div>

            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-hover table-head-border">
                    <thead>
                    <tr>
                        <th>STT</th>
                        <th>Thương hiệu
                        <a class="btn btn-link text-success p-0" type="button"
                                                    ng-click="addListBrand()">
                            <i class="fa fa-plus"></i>
                        </a></th>
                        </th>
                        <th class="text-center v-align-middle" >
                            Hãng sản xuất
                        </th>
                        <th class="text-center v-align-middle" >
                            Đại diện hãng <span class="text-danger">*</span>
                        </th>
                        <th class="text-center v-align-middle" >
                            Mua hàng <span class="text-danger">*</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="brand in form.brands track by $index">
                        <td class="text-left" rowspan="<% brand.rowspan %>"><% $index + 1 %></td>
                        <td class="text-left" rowspan="<% brand.rowspan %>">
                                <% brand.brand_name %>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $index + '.brand_id'][0] %></strong>
                            </span>
                            <button class="btn btn-link text-danger p-0" type="button"
                                    ng-click="form.removeBrand($index)">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>

                        <td colspan="3" class="p-0"></td>
                    </tr>

                    <tr ng-repeat="manu in brand.manufactures track by $index">
                        <td class="text-left">
                            <% manu.manufactures_name %>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.manufactures_id'][0] %></strong>
                            </span>
                            <button class="btn btn-link text-danger p-0" type="button"
                                    ng-click="brand.removeManufacture($index)">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>

                        <td class="text-center"  ng-class="{'error': errors && (errors['brands.' + $parent.$index + '.manufactures.' + $index + '.brand_employee_id'][0])}">
                            <select ng-if="manu.brand_department_id || manu.brand_employee_id" class="form-control employee_id" ng-select2 ng-model="manu.brand_employee_id">
                                <option value="">Chọn nv đại diện hãng</option>
                                <option ng-repeat="e in getEmployees()" value="<% e.id %>" ng-selected="e.id == manu.brand_employee_id"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.brand_employee_id'][0] %></strong>
                            </span>
                        </td>

                        <td class="text-center" ng-class="{'error': errors && (errors['brands.' + $parent.$index + '.manufactures.' + $index + '.buy_employee_id'][0])}">
                            <select ng-if="manu.buy_department_id || manu.buy_employee_id" class="form-control employee_id" ng-select2 ng-model="manu.buy_employee_id">
                                <option value="">Chọn nv mua hàng</option>
                                <option ng-repeat="e in getEmployees()" ng-selected="e.id == manu.buy_employee_id" value="<% e.id %>"><% e.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.buy_employee_id'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>

                    <tr ng-if="!form.brands.length">
                        <td colspan="5">Chưa có dữ liệu</td>
                    </tr>
                    </tbody>
                </table>

                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['brands'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>

<style>
    .error {
        background-color: antiquewhite;
    }
</style>
