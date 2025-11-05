<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ngày kiểm kê</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control date"
                                value="<% form.inventory_time %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kho</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.warehouses" multiple>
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
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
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
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item ml-auto">
                        <a class="nav-link btn btn-info" href="javascript:void(0)" ng-click="updateStock(form)">
                            <i class="fa fa-refresh" title="Làm mới số liệu"></i>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>Kho</th>
                                    <th>Vị trí</th>
                                    <th>Lô</th>
                                    <th>Số lượng tồn trên sổ</th>
                                    <th class="text-center v-align-middle">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="searchProduct(getOptions())" ng-disabled="!form.warehouses || !form.warehouses.length">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                        <td colspan="4" class="p-0"></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="position in product.positions">
                                        <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position.warehouse.code || position.warehouse.code %></td>
                                        <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position.code || position.position_code %></td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="detail in position.details">
                                        <td ><% detail.lot.lot_number || detail.lot_number %></td>
                                        <td class="text-center"><% detail.qty %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="10">Chưa chọn hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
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
                                <th class="text-center v-align-middle">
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
                                        <select class="select2-dynamic form-control" ng-model="m.employee_id">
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
                                        <select class="form-control" ng-model="m.role_id">
                                            <option value="">Chọn chức vụ</option>
                                            <option ng-repeat="r in m.roles" value="<% r.id %>" ng-selected="m.role_id == r.id">
                                                <% r.display_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.role_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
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
