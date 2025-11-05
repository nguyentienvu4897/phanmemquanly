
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
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="isShow">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <span class="invalid-feedback d-block">(*) Dữ liệu gửi lên không được vượt quá 200 Thương hiệu</span>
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
                        <th>Thương hiệu  <span class="text-danger" ng-if="is_approve">*</span>
                            <a class="btn btn-link text-success p-0" type="button"
                                                    ng-click="form.addBrand()" ng-if="! isShow">
                                <i class="fa fa-plus"></i>
                            </a></th>
                        <th class="text-center v-align-middle" >
                            Hãng sản xuất <span class="text-danger" ng-if="is_approve">*</span>
                        </th>
                        <th class="text-center v-align-middle" >
                            Phòng đại diện hãng <span class="text-danger" ng-if="is_approve">*</span>
                        </th>
                        <th class="text-center v-align-middle" >
                            Phòng mua hàng <span class="text-danger" ng-if="is_approve">*</span>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="brand in form.brands track by $index">
                        <td class="text-center" rowspan="<% brand.rowspan %>"><% $index + 1 %></td>
                        <td class="text-center" rowspan="<% brand.rowspan %>">
                            <select class="form-control" ng-select2 ng-model="brand.brand_id" ng-disabled="isShow" ng-change="form.changeBrand(brand)">
                                <option value="">Chọn thương hiệu</option>
                                <option ng-value="b.id" ng-repeat="b in brand.brands" ng-selected="brand.brand_id == b.id">
                                    <% b.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $index + '.brand_id'][0] %></strong>
                            </span>

                            <button class="btn btn-link text-danger p-0" type="button"
                                    ng-click="form.removeBrand($index)" ng-if="! isShow">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>

                        <td colspan="3" class="p-0"></td>
                    </tr>

                    <tr ng-repeat="manu in brand.manufactures track by $index">
                        <td class="text-center">
                            <select class="form-control" ng-select2 ng-model="manu.manufactures_id" ng-disabled="isShow">
                                <option value="">Chọn hãng sản xuất</option>
                                <option ng-value="m.id" ng-repeat="m in manufactures" ng-selected="manu.manufactures_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.manufactures_id'][0] %></strong>
                            </span>
                            <button class="btn btn-link text-danger p-0" type="button"
                                    ng-click="brand.removeManufacture($index)" ng-if="! isShow">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>

                        <td class="text-center"  ng-class="{'error': errors && (errors['brands.' + $parent.$index + '.manufactures.' + $index + '.brand_department_id'][0] == 'Đã trùng với phòng đang phụ trách')}">
                            <select class="form-control" ng-select2 ng-model="manu.brand_department_id" ng-disabled="isShow">
                                <option value="">Chọn phòng đại diện hãng</option>
                                <option ng-value="d.id" ng-repeat="d in departments" ng-selected="manu.brand_department_id == d.id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.brand_department_id'][0] %></strong>
                            </span>
                        </td>

                        <td class="text-center" ng-class="{'error': errors && (errors['brands.' + $parent.$index + '.manufactures.' + $index + '.buy_department_id'][0] == 'Đã trùng với phòng đang phụ trách')}">
                            <select class="form-control" ng-select2 ng-model="manu.buy_department_id" ng-disabled="isShow">
                                <option value="">Chọn phòng mua hàng</option>
                                <option ng-value="d.id" ng-repeat="d in departments" ng-selected="manu.buy_department_id == d.id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $parent.$index + '.manufactures.' + $index + '.buy_department_id'][0] %></strong>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left" colspan="3">
                            <button class="btn btn-link text-success p-0" type="button"
                               ng-click="brand.addManufacture()" ng-if="! isShow">
                                <i class="fa fa-plus"></i> Thêm hãng sản xuất
                            </button>

                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brands.' + $index + '.manufactures'][0] %></strong>
                            </span>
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
