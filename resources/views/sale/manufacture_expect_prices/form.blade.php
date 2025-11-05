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
                            <label>Hãng sản xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.manufacture_id">
                                <option value="">Chọn hãng</option>
                                <option ng-repeat="m in form.manufactures" value="<% m.id %>" ng-selected="m.id == form.manufacture_id">
                                    <% m.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.manufacture_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>Ngày hiệu lực</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control date" ng-model="form.effect_date">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.effect_date[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label>Hàng hóa ngoại lệ</label>
                            <div class="form-control d-flex flex-wrap">
                                <div class="btn btn-info mx-1 my-1" ng-repeat="p in form.except_products">
                                    <% p.code %> - <% p.name || p.product_name %>
                                    <a href="javascript:void(0)" class="text-light ml-1" ng-click="form.removeProduct($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <button class="btn btn-info mx-1 my-1" ng-click="searchProduct()"><i class="fa fa-plus"></i></button>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.product_ids[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                                <tr>
                                    <th>Loại giá</th>
                                    <th>Thay đổi (%)</th>
                                    <th>Định mức đàm phán giá (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="t in form.types track by $index">
                                    <td>
                                        <% t.name %>
                                    </td>
                                    <td>
                                        <input class="form-control" ng-model="t._change" type="number" step=".1">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                            <strong><% errors['types.' + $index + '.change'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control" ng-model="t._sale_max_percent" type="number">
                                            <span class="input-group-addon">%</span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                            <strong><% errors['types.' + $index + '.sale_max_percent'][0] %></strong>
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
