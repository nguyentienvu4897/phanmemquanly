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
                            <select class="form-control select2-dynamic department_id" ng-model="form.division_department_id" disabled>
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
                            <th class="v-align-middle">STT</th>
                            <th width="300px" class="v-align-middle">Nhân viên  <span class="text-danger">(*)</span></th>
                            <th class="v-align-middle">Tỉnh/TP </th>
                            <th class="text-center v-align-middle" width="150px">
                                Phụ trách tất cả các hãng
                            </th>
                            <th class="text-center v-align-middle">
                                Hãng xe phụ trách
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="e in form.employees track by $index">
                        <td class="text-center" rowspan="<% e.rowspan %>"><% $index + 1 %></td>
                        <td class="text-left" rowspan="<% e.rowspan %>">
                           <% e.name %>
                        </td>
                        <td colspan="4" class="p-0"></td>
                    </tr>

                    <tr ng-repeat="p in e.provinces track by $index">
                        <td class="text-center">
                            <% p.province_name %>
                        </td>
                        <td class="text-center">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="in_charge<% $index %>" ng-model="p.in_charge" disabled>
                                    <label class="border-checkbox-label m-0" for="in_charge<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <% p.vehicle_manufact_name %>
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
    <a href="{{ route('division_market_employee.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
