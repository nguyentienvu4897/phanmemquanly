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
                            <select class="form-control select2-dynamic department_id" ng-model="form.division_department_id" ng-change="filterDepartment();" ng-disabled="isShow === 'edit' || isShow === 'show'">
                                <option value="none">Chọn phòng ban</option>
                                <option value="<% d.department_id %>" ng-repeat="d in departments" ng-selected="form.division_department_id == d.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['division_department_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="isShow === 'show'">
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
                            <th class="v-align-middle">STT</th>
                            <th width="300px" class="v-align-middle">Nhân viên  <span class="text-danger">(*)</span></th>
                            <th width="200px" class="v-align-middle">Tỉnh/TP </th>
                            <th class="text-center v-align-middle" width="150px">
                                Phụ trách tất cả các hãng
                            </th>
                            <th class="text-center v-align-middle">
                                Hãng xe phụ trách
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="(ek, e) in form.employees track by $index">
                        <td class="text-center" rowspan="<% e.rowspan %>"><% $index + 1 %></td>
                        <td class="text-left" rowspan="<% e.rowspan %>">
                           <% e.name %>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employees.' + $index + '.employee_id'][0] %></strong>
                            </span>
                        </td>
                        <td colspan="4" class="p-0"></td>
                    </tr>

                    <tr ng-repeat="(pk,p) in e.provinces track by $index">
                        <td class="text-center">
                            <select class="form-control select2-dynamic province_id"
                                ng-class="{'is-invalid': errors && errors['employees.' + $parent.$index + '.provinces.' + $index + '.province_id'][0]}"
                                ng-model="p.province_id"  ng-change="filterProvince(p);">
                                <option value="">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in s_provinces"
                                        ng-selected="p.province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employees.' + $parent.$index + '.provinces.' + $index + '.province_id'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="in_charge<% $parent.$index %><% $index %>" ng-model="p.in_charge" ng-disabled="isShow === 'show' || !(p.is_all_vehicle)">
                                    <label class="border-checkbox-label m-0" for="in_charge<% $parent.$index %><% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="text-center"  ng-if="isShow != 'show'">
                                <select class="select2 form-control" ng-select2 ng-model="p.vehicle_manufact_ids" multiple ng-if="!p.in_charge">
                                    <option ng-repeat="v in p.vehicleManufacts" ng-value="v.id" ng-selected="arrayInclude(p.vehicle_manufact_ids, v.id)">
                                        <% v.name %>
                                    </option>
                                </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employees.' + $parent.$index + '.provinces.' + $index + '.vehicle_manufact_ids'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-center" ng-if="isShow != 'show'">
                            <button class="btn btn-link text-danger p-0" type="button"
                                    ng-click="e.removePovince(pk)"  ng-if="isShow != 'show'">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-left" colspan="4">
                            <button class="btn btn-link text-success p-0" type="button"
                               ng-click="e.addProvince()">
                                <i class="fa fa-plus"></i> Thêm thị trường
                            </button>

                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employees.' + $index + '.provinces'][0] %></strong>
                            </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    <tr ng-if="!form.employees.length">
                        <td colspan="6">Chưa có dữ liệu</td>
                    </tr>
                    </tbody>
                </table>

                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['employees'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)" ng-disabled="loading.submit" ng-if="isShow != 'show'">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>

    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading.submit" ng-if="isShow != 'show'">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('division_market_employee.edit', [$objects->id ?? '']) }}" class="btn btn-info btn-cons" ng-if="isShow == 'show'">
        <i class="fa fa-pencil"></i> Sửa
    </a>
    <a href="#" ng-click="openDivisionHistory()" class="btn btn-danger btn-cons" ng-if="isShow == 'show'">
        <i class="fa fa-history"></i> Lịch sử phiếu
    </a>
    <a href="{{ route('division_market_employee.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
