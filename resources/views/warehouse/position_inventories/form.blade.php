<style>
    .classify-section {
        height: 300px;
        max-height: 300px;
        overflow: auto;
        border: 1px solid #ccc;
        padding: 5px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày kiểm kê</label>
                            <input type="text" class="form-control date"
                                value="<% form.created_at %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho vật lý</label>
                            <select class="form-control select2" ng-model="form.warehouses" ng-disabled="show">
                                <option value="">Chọn kho kiểm</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="arrayInclude(form.warehouses, w.id)">
                                    <% w.code %> - <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouses'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <label>Nhà <span class="text-danger">(*)</span></label>
                        <div class="classify-section">
                            <div style="text-align: right" ng-if="!show">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" ng-model="search_houses" ng-change="searchHouse()" placeholder="tên hoặc mã nhà"
                                               id="search_houses">
                                    </div>
                                </div>
                            </div>
                            <div class="border-checkbox-section my-1" ng-if="!show">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="pick_all_houses"
                                        ng-click="pickAllHouses()" ng-checked="isCheckedAllHouse()" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="pick_all_houses">Chọn hết</label>
                                </div>
                            </div>
                             <div ng-repeat="w in form.warehouses">
                                <div class="border-bottom mb-1"><b><% findWarehouse(w).code %> - <% findWarehouse(w).name %></b>
                                    &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                    <input class="border-checkbox" type="checkbox" id="pick_all_houses<% w %>"
                                        ng-click="pickAllHouses(w)" ng-checked="isCheckedAllHouse(w)" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="pick_all_houses<% w %>">chọn hết</label>
                                </div>
                                <div class="border-checkbox-section mb-1 ml-2" ng-repeat="h in warehouseHouses(w)">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="house<% $parent.$index %><% $index %>"
                                            name="houses[]" value="<% h.id %>" ng-click="toggleHouse($event)" ng-checked="arrayInclude(form.houses, h.id)" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="house<% $parent.$index %><% $index %>"><% h.code %> - <% h.name %></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>Dãy <span class="text-danger">(*)</span></label>
                        <div class="classify-section">
                            <div style="text-align: right" ng-if="!show">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" ng-model="search_rows" ng-change="searchRows()" placeholder="tên hoặc mã dãy"
                                               id="search_rows">
                                    </div>
                                </div>

                            </div>
                            <div class="border-checkbox-section my-1" ng-if="!show">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox pick_all_rows" type="checkbox" id="pick_all_rows"
                                        ng-click="pickAllRows()" ng-checked="isCheckedAllRow(h)" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="pick_all_rows">Chọn hết</label>
                                </div>
                            </div>
                            <div ng-repeat="h in form.houses">
                                <div class="border-bottom mb-1"><b><% findHouse(h).code %> - <% findHouse(h).name %></b>
                                    &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                    <input class="border-checkbox pick_all_rows" type="checkbox" id="pick_all_rows<% h %>"
                                        ng-click="pickAllRows(h)" ng-checked="isCheckedAllRow(h)" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="pick_all_rows<% h %>">chọn hết</label>
                                </div>
                                <div class="border-checkbox-section mb-1 ml-2" ng-repeat="r in houseRows(h)">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="row<% $parent.$index %><% $index %>"
                                            name="rows[]" value="<% r.id %>" ng-click="toggleRow($event)" ng-checked="arrayInclude(form.rows, r.id)" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="row<% $parent.$index %><% $index %>"><% r.code %> - <% r.name %></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>Khoang <span class="text-danger">(*)</span></label>
                        <div class="classify-section">
                            <div style="text-align: right" ng-if="!show">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" ng-model="search_spaces" ng-change="searchSpaces()" placeholder="tên hoặc mã khoang"
                                               id="search_spaces">
                                    </div>
                                </div>

                            </div>
                            <div class="border-checkbox-section my-1" ng-if="!show">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="pick_all_spaces"
                                            ng-click="pickAllSpaces()" ng-checked="isCheckedAllSpace()" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="pick_all_spaces">Chọn hết</label>
                                </div>
                            </div>
                            <div ng-repeat="r in form.rows">
                                <div class="border-bottom mb-1"><b><% findRow(r).h_code %> - <% findRow(r).h_name %> | <% findRow(r).code %> - <% findRow(r).name %>
                                        &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                        <input class="border-checkbox" type="checkbox" id="pick_all_spaces<% r %>"
                                            ng-click="pickAllSpaces(r)" ng-checked="isCheckedAllSpace(r)" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="pick_all_spaces<% r %>">chọn hết</label>
                                    </b>
                                </div>
                                <div class="border-checkbox-section mb-1 ml-2" ng-repeat="s in rowSpaces(r)">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="space<% $parent.$index %><% $index %>"
                                            name="spaces[]" value="<% s.id %>" ng-click="toggleSpace($event)" ng-checked="arrayInclude(form.spaces, s.id)" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="space<% $parent.$index %><% $index %>"><% s.code %> - <% s.name %></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>Vị trí <span class="text-danger">(*)</span></label>
                        <div class="classify-section">
                            <div style="text-align: right" ng-if="!show">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" ng-model="search_position" ng-change="searchPosition()" placeholder="tên hoặc mã vị trí"
                                            id="search_position">
                                    </div>
                                </div>

                            </div>
                            <div class="border-checkbox-section my-1" ng-if="!show">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="pick_all_position"
                                        ng-click="pickAllPosition()"  ng-checked="isCheckedAllPosition()" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="pick_all_position">Chọn hết</label>
                                </div>
                            </div>
                            <div class="border-bottom mb-1 text-success" ng-if="form.warehouses && form.warehouses.length">
                                <div ng-repeat="w in form.warehouses">
                                    <div class="border-bottom mb-1 ml-2" ng-if="warehousePositions(w).length > 0">
                                        <input type="hidden" name="ware_id_hidden" ng-value="<% w.id %>">
                                        <b><% findWarehouse(w).code %> - <% findWarehouse(w).name %></b>
                                        &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                        <input class="border-checkbox" type="checkbox" id="pick_all_free_positions<% w %>"
                                            ng-click="pickAllFreePositions(w)" ng-checked="isCheckedAllFreePosition(w)" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="pick_all_free_positions<% w %>">chọn hết</label>
                                    </div>
                                    <div class="border-checkbox-section mb-1 ml-3" ng-repeat="p in warehousePositions(w)">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="free-position<% $parent.$index %><% $index %>"
                                                   name="positions[]" ng-value="p.id" ng-click="togglePosition($event)" ng-checked="arrayInclude(form.positions, p.id)" ng-disabled="show">
                                            <label class="border-checkbox-label m-0" for="free-position<% $parent.$index %><% $index %>"><% p.code %> - <% p.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div ng-repeat="s in form.spaces">
                                <div class="border-bottom mb-1 ml-2" ng-if="spacePositions(s).length > 0"><b><% findSpace(s).h_code %> - <% findSpace(s).h_name %> | <% findSpace(s).r_code %> - <% findSpace(s).r_name %> | <% findSpace(s).code %> - <% findSpace(s).name %></b>
                                    &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                    <input class="border-checkbox" type="checkbox" id="pick_all_position<% s %>"
                                        ng-click="pickAllPosition(s)" ng-checked="isCheckedAllPosition(s)">
                                    <label class="border-checkbox-label m-0" for="pick_all_position<% s %>" ng-disabled="show">chọn hết</label>
                                </div>
                                <div class="border-checkbox-section mb-1 ml-2" ng-repeat="p in spacePositions(s)">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="position<% $parent.$index %><% $index %>"
                                               name="positions[]" value="<% p.id %>" ng-click="togglePosition($event)" ng-checked="arrayInclude(form.positions, p.id)" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="position<% $parent.$index %><% $index %>"><% p.code %> - <% p.name %></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-right" ng-if="!show">
                    <button class="btn btn-primary" ng-click="filter()" ng-disabled="loading.filter">
                        <i ng-if="!loading.filter" class="fa fa-filter"></i>
                        <i ng-if="loading.filter" class="fa fa-spinner fa-spin"></i>
                        Lấy vị trí
                    </button>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Vị trí <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="!loading.filter">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Nhà Kho</th>
                                    <th rowspan="2">Vị trí</th>
                                    <th rowspan="2">Tên hàng</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng</th>
                                    <th rowspan="2">Thương hiệu</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">SL tồn</th>
                                    <th colspan="4">Chi tiết tồn theo công ty</th>
                                </tr>
                                <tr>
                                    <th>Công ty</th>
                                    <th>Lô</th>
                                    <th>SL</th>
                                    <th>Cộng</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="i in form.items">
                                        <td rowspan="<% i.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% i.rowspan %>" class="v-align-middle"><% i.space.row.house.code || i.position.space.row.house.code %> </td>
                                        <td rowspan="<% i.rowspan %>" class="v-align-middle"><% i.code || i.position_code %></td>
                                    </tr>
                                    <tr ng-repeat-start="product in i.products">
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product.name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product.model.name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product.code %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product.brand.name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_base.name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle text-center"><% product.qty | number %></td>
                                    </tr>
                                    <tr ng-repeat-start="company in product.companies" ng-init="detail = company.details[0]">
                                        <td class="v-align-middle" rowspan="<% company.rowspan %>"><% company.company_code %></td>
                                        <td class="v-align-middle"><% detail.lot.lot_number %></td>
                                        <td class="text-center v-align-middle"><% detail.qty %></td>
                                        <td class="text-center v-align-middle" rowspan="<% company.rowspan %>"><% company.qty | number %></td>
                                    </tr>
                                    <tr ng-repeat="detail in company.details" ng-if="$index > 0">
                                        <td class="v-align-middle"><% detail.lot.lot_number %></td>
                                        <td class="text-center v-align-middle"><% detail.qty %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="!form.items.length">
                                        <td colspan="13">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div ng-if="loading.filter">
                                <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['items'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="thanh_vien">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Thành viên</th>
                                <th>Chức vụ</th>
                                <th class="text-center v-align-middle" ng-if="!show">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="form.addMember()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="m in form.members">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td style="width: 400px">
                                        <select class="select2-dynamic form-control" ng-model="m.employee_id" ng-disabled="show">
                                            <option value="">Chọn thành viên</option>
                                            <option ng-repeat="e in form.employees" value="<% e.id %>" ng-selected="m.employee_id == e.id">
                                                <% e.info.fullname %> - <% e.info.department.code %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.employee_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <select class="form-control" ng-model="m.role_id" ng-disabled="show">
                                            <option value="">Chọn chức vụ</option>
                                            <option ng-repeat="r in m.roles" value="<% r.id %>" ng-selected="m.role_id == r.id">
                                                <% r.display_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.role_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeMember($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.members.length">
                                    <td colspan="4">Chưa có thành viên</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['members'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
