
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
                            <select class="form-control select2-dynamic department_id" ng-model="form.department_id" ng-change="filterDepartment();" disabled>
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
                            <input type="text" class="form-control" ng-model="form.note" disabled>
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
                        <th>Thương hiệu</th>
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
                        </td>

                        <td colspan="3" class="p-0"></td>
                    </tr>

                    <tr ng-repeat="manu in brand.manufactures track by $index">
                        <td class="text-left">
                            <% manu.manufactures_name %>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.manufactures_id'][0] %></strong>
                            </span>
                        </td>

                        <td class="text-center">
                            <% manu.brand_employee.info.code + ' - ' + manu.brand_employee.info.fullname %>
                        </td>

                        <td class="text-center">
                            <% manu.buy_employee.info.code + ' - ' + manu.buy_employee.info.fullname %>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>

                    <tr ng-if="! form.brands.length">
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
