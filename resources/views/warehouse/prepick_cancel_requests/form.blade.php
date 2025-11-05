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
                    <div class="col-md-6" ng-if="!form.id">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-customers" id="select-customer" ng-model="form.customer_id" ng-disabled="form.id" ng-change="updateStock(form)">
                                <option value="">Chọn khách hàng</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.customer_id">
                                <strong><% errors.customer_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <input class='form-control' value="<% form.customer.code %> - <% form.customer.fullname %>" disabled />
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
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Cần hủy</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th colspan="2" class="text-center">Số lượng</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th class="text-center v-align-middle" rowspan="2">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()" ng-disabled="!form.customer_id">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        <tr>
                            <th class="text-center">Có thể hủy</th>
                            <th class="text-center">Yêu cầu hủy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_cancel, 'invalid': !product.is_valid}">
                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_cancel">
                                        <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td class="v-align-middle">
                                <div><% product.product_name %></div>
                            </td>
                            <td><% product.model.name %></td>
                            <td><% product.code %></td>
                            <td><% product.brand.name %></td>
                            <td class="text-center"><% product.prepick_qty | number %></td>
                            <td>
                                <input class="form-control" ng-model="product.qty" ng-disabled="!product.need_cancel">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>
                            <td>
                                <select class="form-control select2-dynamic" ng-model="product.unit_id" ng-change="updateStock(form)" disabled>
                                    <option ng-repeat="u in product.units" ng-value="u.unit_id" ng-selected="product.unit_id == u.unit_id">
                                        <% u.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.unit_id']">
                                    <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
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
                            <td colspan="10">Không có hàng hóa</td>
                        </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
<style>
    #search-product-table_filter {
        display: none!important;
    }
</style>
<div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="row mb-2">
                    <div class="col-md-4">
                        <input class="form-control" placeholder="Tên hàng" type="text"
                            ng-model="search.name">
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" placeholder="Mã hàng" type="text"
                            ng-model="search.code">
                    </div>
                    <div class="col-md-4">
                        <button class='btn btn-info' title="Tìm kiếm" ng-click="submitSearch()"><i class='fa fa-search'></i></button>
                        <button class='btn btn-success' title="Tất cả" ng-click="resetSearchProduct()"><i class="fa fa-refresh"></i></button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Ảnh</th>
                            <th class="text-center v-align-middle">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Model</th>
                            <th class="text-center v-align-middle">Mã</th>
                            <th class="text-center v-align-middle">ĐVT</th>
                            <th class="text-center v-align-middle">Đang giữ</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
