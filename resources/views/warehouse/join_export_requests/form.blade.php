<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6" ng-if="!form.is_export_direct">
                        <div class="form-group">
                            <label>Kho xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.warehouse_id" ng-change="updateStock(form)">
                                <option value="">Chọn kho</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warehouse_id">
                                <strong><% errors.warehouse_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                <input class="border-checkbox" type="checkbox" id="xuat_thang" ng-model="form.is_export_direct" ng-change="updateStock(form)">
                                <label class="border-checkbox-label" for="xuat_thang">Xuất thẳng</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                        <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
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
                        <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                            Danh sách tổng hợp
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Hàng cần ghép</th>
                                    <th rowspan="2">Cần</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th colspan="2">Công thức</th>
                                    <th rowspan="2" class="text-center v-align-middle">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="searchProduct()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Nguyên vật liệu</th>
                                    <th>Số lượng</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <div><% product.product_name %></div>
                                            <b>Model: </b> <% product.model_name %><br>
                                            <b>Mã: </b> <% product.code %><br>
                                            <b>Thương hiệu: </b> <% product.brand_name %><br>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <input class="form-control short-quantity" type="number" ng-model="product.qty">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                                <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['products.' + $index + '.unit_id']">
                                                <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="rp in product.recipe_products">
                                        <td>
                                            <div><% rp.product_name || rp.product.name %></div>
                                            <b>Model: </b> <% rp.model_name || rp.model.name %><br>
                                            <b>Mã: </b> <% rp.code %><br>
                                        </td>
                                        <td>
                                            <% rp.qty %>
                                            <% rp.unit_name %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="7">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tong_hop">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>Tồn</th>
                                    <th>Yêu cầu xuất</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="p in form.all_products" ng-class="{'invalid': p.in_stock < p.qty}">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% p.product_name %></td>
                                        <td><% p.code %></td>
                                        <td><% p.unit_name %></td>
                                        <td class="text-center"><% p.in_stock | number %></td>
                                        <td class="text-center"><% p.qty | number %></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
