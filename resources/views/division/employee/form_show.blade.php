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
        @if ($objects->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label>Duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.approved_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approved_comment">
                            <strong><% errors.approved_comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            @else
            <div class="card" ng-if="form.approved_comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group" ng-if="form.approved_comment">
                        <label>Duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.approved_comment" disabled></textarea>
                    </div>
                </div>
            </div>
            @endIf
    </div>
</div>
<hr>
<div class="text-right">
        @if ($objects->canApprove())
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    Không duyệt
                </button>
                <a href="{{ route('division_market_employee.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
        @else
            @if ($objects->canEdit())
                <a href="{{ route('division_market_employee.edit', [$objects->id ?? '']) }}" class="btn btn-info btn-cons" ng-if="isShow == 'show'">
                    <i class="fa fa-pencil"></i> Sửa
                </a>
            @endIf
            <a href="{{ route('division_market_employee.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
            </a>
        @endif
        
        <a href="#" ng-click="openDivisionHistory()" class="btn btn-danger btn-cons" ng-if="isShow == 'show'">
            <i class="fa fa-history"></i> Lịch sử phiếu
        </a>
</div>
