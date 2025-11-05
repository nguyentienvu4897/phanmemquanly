<style>
    .range-radio {
        width: 160px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Chi tiết</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tên</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.name">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['name'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Chương trình</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.combo_category_id">
                                <option value="">Chọn chương trình</option>
                                <option ng-repeat="c in categories" value="<% c.id %>" ng-selected="c.id == form.combo_category_id">
                                    <% c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['status']">
                                <strong><% errors['combo_category_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Danh sách hàng áp dụng <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_tiet"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_tiet')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_tiet')" title="Vui lòng kiểm tra lại mục này"></i> Các mốc khuyến mại <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hang_km"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('hang_km')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_km')" title="Vui lòng kiểm tra lại mục này"></i> Danh sách hàng khuyến mại <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng</th>
                                        <th>ĐVT</th>
                                        <th>SL khuyến mại</th>
                                        <th class="text-center v-align-middle">
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="searchProductType = 'product';searchProduct()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <div><% product.product_name %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.model_name || product.model.name %></td>
                                        <td class="v-align-middle"><% product.code %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="number" class="form-control" ng-model="product.max_qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $index + '.max_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="6">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['products']">
                            <strong><% errors['products'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="chi_tiet">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="cost-cell">Số lượng</th>
                                        <th>Hàng khuyến mãi</th>
                                        <th class="text-center v-align-middle">
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="searchProductType = 'product';searchProduct()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="c in form.checkpoints">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <input class="form-control" type="number" ng-model="c.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td style="min-width: 600px">
                                            <div class="border mb-2 promo-group p-2" ng-repeat="g in c.groups">
                                                <div ng-repeat="o in g.options">
                                                    <div class="d-flex align-items-center">
                                                        <b ng-if="$index == 0" style="width: 50px">Nhận: </b>
                                                        <b ng-if="$index > 0" style="width: 50px">Hoặc: </b>
                                                        <div class="border mb-2 p-2">
                                                            <div ng-repeat="p in o.products">
                                                                <div class="d-flex promo-group-item m-1 align-items-center">
                                                                    <span ng-if="$index == 0" style="width: 100px">Nhận: </span>
                                                                    <span ng-if="$index > 0" style="width: 100px">Và: </span>
                                                                    <div class="promo-group-item-name ml-2"><b><% p.code %></b> - <% p.product_name %></div>
                                                                    <input class="form-control short-quantity mx-2" type="number" ng-model="p.qty">
                                                                    <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="p.unit_id">
                                                                        <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                                        </option>
                                                                    </select>
                                                                    <button class="btn btn-link text-danger ml-2" ng-click="o.removeProduct($index)"><i class="fa fa-times"></i></button>
                                                                </div>
                                                                <span class="invalid-feedback d-block" role="alert">
                                                                    <strong><% errors['checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                </span>
                                                                <span class="invalid-feedback d-block" role="alert">
                                                                    <strong><% errors['checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                                                </span>
                                                            </div>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['checkpoints.' + $parent.$parent.$index + '.groups.' + $parent.$index + '.options.' + $index + '.products'][0] %></strong>
                                                            </span>
                                                            <button class="btn btn-link" ng-click="addOption(o);searchProduct()">
                                                                <i class="fa fa-plus"></i> Và
                                                            </button>
                                                            <button class="btn btn-link text-danger"
                                                                ng-click="g.removeOption($index)" ng-if="c.groups && c.groups.length">
                                                                <i class="fa fa-times"></i> Xóa
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['checkpoints.' + $parent.$index + '.groups.' + $index + '.options'][0] %></strong>
                                                </span>
                                                <button class="btn btn-link" ng-click="g.addOption()">
                                                    <i class="fa fa-plus"></i> Hoặc
                                                </button>
                                                <button class="btn btn-link text-danger"
                                                    ng-click="c.removeGroup($index)" ng-if="c.groups && c.groups.length">
                                                    <i class="fa fa-times"></i> Xóa
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['checkpoints.' + $index + '.groups'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="c.addGroup()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeCheckpoint($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-center v-align-middle">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['checkpoints'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="form.addCheckpoint()"><i class="fa fa-plus"></i> Thêm điều kiện</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hang_km">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã hàng</th>
                                    <th>Tên hàng</th>
                                    <th>ĐVT</th>
                                    <th>SL khuyến mại <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="promotion in form.promotions track by $index">
                                    <td><% $index + 1 %></td>
                                    <td><% promotion.code %></td>
                                    <td><% promotion.product_name %></td>
                                    <td><% promotion.unit_name %></td>
                                    <td>
                                        <input class="form-control" type="number" ng-model="promotion.qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['promotions.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="promotion.note">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['promotions.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
