<div class="card">
    <div class="card-header">
        <h4>Giá theo đơn vị</h4>
    </div>
    <div class="card-block">
        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
            <li class="nav-item" ng-repeat="u in product.units">
                <a class="nav-link h-100 d-flex align-items-center" data-toggle="tab" ng-click="product.unit = $index"
                   href="#units<% $index %>" role="tab" ng-class="{'active': product.unit == $index}">
                    <span ng-if="!u.is_base"><% u.unit_name %></span>
                    <b ng-if="u.is_base" title="Đơn vị cơ bản"><% u.unit_name %></b>
                    <button class="btn btn-link text-danger" ng-click="product.removeUnit($index)" ng-if="u.can_delete">
                        <i class="fa fa-times"></i>
                    </button>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="javascript:void(0)">
                    <button class="btn btn-link text-info" ng-click="product.addUnit()">
                        <i class="fa fa-plus" ></i>
                    </button>
                </a>
            </li>
        </ul>
        <div class="tab-content tab-custom">
            <div class="tab-pane p-0" ng-repeat="u in product.units" id="units<% $index %>" ng-class="{'active': product.unit == $index}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" ng-if="!u.is_base">Đơn vị </label>
                            <label class="form-label required-label" ng-if="u.is_base">Đơn vị cơ bản</label>
                            <select ng-model="u.unit_id" class="select2-dynamic form-control" ng-disabled="!u.can_edit">
                                <option value="">Chọn đơn vị</option>
                                <option ng-repeat="unit in u.availableUnits()" ng-value="unit.id" ng-selected="u.unit_id == unit.id"><% unit.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['units.' + $index + '.unit_id']">
                                        <strong><% errors['units.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hệ số quy đổi </label>
                            <input class="form-control" type="number" step=".1" ng-model="u._unit_coefficient" ng-if="!u.is_base" ng-disabled="!u.can_edit">
                            <input class="form-control" type="text" ng-value="1" ng-if="u.is_base" disabled>
                            <div ng-repeat="o in u.other_units" class="text-info">
                                <small><i>1 <% u.unit_name %> = <% u.unit_coefficient / o.unit_coefficient %> <% o.unit_name %></i></small>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['units.' + $index + '.unit_coefficient']">
                                        <strong><% errors['units.' + $index + '.unit_coefficient'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Giá vốn </label>
                            <input class="form-control" type="text" ng-model="u.cost_price" />
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['units.' + $index + '.cost_price']">
                                        <strong><% errors['units.' + $index + '.cost_price'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Giá mua ngoài</label>
                            <input class="form-control" type="text" ng-model="u.buy_price" />
                            <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['units.' + $index + '.buy_price'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hệ số tính định mức hàng thúc đẩy bán</label>
                            <input class="form-control" type="number" step="0.1" ng-model="u.sale_max_percent_coefficient" />
                            <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['units.' + $index + '.sale_max_percent_coefficient'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group custom-group">
                            <label class="form-label">Định mức đàm phán giá hàng thúc đẩy bán(%)</label>
                            <input class="form-control" type="number" ng-model="u.liquidation_sale_max_percent_coefficient"
                                   ng-disabled="u.according_base_price"
                            />
                        </div>
                        <div class="border-checkbox-section" style="margin-top: 10px">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="according_base_price-<% $index %>"
                                       ng-model="u.according_base_price">
                                <label class="border-checkbox-label m-0" for="according_base_price-<% $index %>">Tính theo giá niêm yết (=%Định mức đàm phán giá * hệ số )</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <table class="table no-more-tables">
                    <thead>
                    <tr>
                        <th>Loại giá</th>
                        <th>Hệ số</th>
                        <th>Giá công thức</th>
                        <th>Giá bán</th>
                        <th>Định mức đàm phán giá (%)</th>
                        <th>Ngày hiệu lực</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="price in u.prices track by $index">
                        <td rowspan="<% price.rowspan %>">
                            <% getNamePrice(price.price_type_id) %> <span class="text-danger">(*)</span>
                            <div ng-if="!price.expected_prices || !price.expected_prices.length"><a href="javascript:void(0)" ng-click="price.addExpectedPrice()">
                                    <small>Thêm giá hiệu lực</small>
                                </a></div>
                        </td>
                        <td>
                            <input class="form-control" ng-model="price.coefficient" type="number" step=".1">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.coefficient'][0] %></strong>
                                        </span>
                        </td>
                        <td>
                            <% price.recipe_price | number %>
                        </td>
                        <td>
                            <div class="input-group mb-0">
                                <input class="form-control" ng-model="price.price" type="text">
                                <span class="input-group-addon">đ</span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.price'][0] %></strong>
                                        </span>

                        </td>
                        <td>
                            <div class="input-group mb-0">
                                <input class="form-control" ng-model="price.sale_max_percent" type="text">
                                <span class="input-group-addon">%</span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.sale_max_percent'][0] %></strong>
                                        </span>
                        </td>
                        <td>
                            <b class="text-success">Đang áp dụng</b>
                        </td>
                    </tr>
                    <tr ng-repeat="p in price.expected_prices">
                        <td>
                            <input class="form-control" ng-model="p.coefficient" type="number" step=".1">
                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.expected_prices.' + $index + '.coefficient'][0] %></strong>
                                        </span>
                        </td>
                        <td>
                            <% p.recipe_price | number %>
                        </td>
                        <td>
                            <div class="input-group mb-0">
                                <input class="form-control" ng-model="p.price" type="text">
                                <span class="input-group-addon">đ</span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.expected_prices.' + $index + '.price'][0] %></strong>
                                        </span>
                        </td>
                        <td>
                            <div class="input-group mb-0">
                                <input class="form-control" ng-model="p.sale_max_percent" type="text">
                                <span class="input-group-addon">%</span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.expected_prices.' + $index + '.sale_max_percent'][0] %></strong>
                                        </span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <input class="form-control date" style="height:38px" ng-model="p.effect_date" type="text">
                                <button class="btn btn-link ml-auto text-danger" ng-click="price.removeExpectedPrice($index)">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.expected_prices.' + $index + '.effect_date'][0] %></strong>
                                        </span>
                        </td>
                    </tr>
                    <tr ng-repeat-end></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
