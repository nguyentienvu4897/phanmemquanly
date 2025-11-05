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
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhân viên</label>
                            <select class="form-control select2 search-employee" ng-model="form.employee_id">
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="e in getEmployees()" value="<% e.id %>" ng-selected="e.id == form.employee_id"><% e.name %></option>
                            </select>

                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['employee_id']">
                                    <strong><% errors['employee_id'][0] %></strong>
                                </span>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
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
                        <th rowspan="2">Tên hàng hóa</th>
                        <th rowspan="2">Model</th>
                        <th rowspan="2">Mã hàng hóa</th>
                        <th rowspan="2">Thương hiệu</th>
                        <th rowspan="2">Khách hàng</th>
                        <th colspan="3" class="text-center">Số lượng</th>
                        <th class="text-center v-align-middle" rowspan="2">
                            <button class="btn btn-link text-success p-0" type="button" ng-disabled="! form.employee_id"
                                    ng-click="searchProduct(form)">
                                <i class="fa fa-plus"></i>
                            </button>
                        </th>
                    </tr>
                    <tr>
                        <th class="text-center">Có thể hủy</th>
                        <th class="text-center">Duyệt hủy</th>
                        <th>Đơn vị tính</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="product in form.products">
                        <td class="v-align-middle text-center" rowspan="<% product.rowspan %>"><% $index + 1 %></td>

                        <td class="v-align-middle" rowspan="<% product.rowspan %>">
                            <div><% product.product_name %></div>
                        </td>
                        <td rowspan="<% product.rowspan %>"><% product.model.name %></td>
                        <td rowspan="<% product.rowspan %>"><% product.code %></td>
                        <td rowspan="<% product.rowspan %>"><% product.brand.name %></td>
                    </tr>
                    <tr ng-repeat="customer in product.customers"  ng-class="{ 'invalid': !customer.is_valid}">
                        <td>
                            <select class="form-control select2-dynamic" ng-model="customer.customer_id"
                                    ng-change="updateStock(customer, product)">
                                <option ng-repeat="c in product.listCustomers" value="<% c.id %>" ng-selected="customer.customer_id == c.id">
                                    <% c.code %> - <% c.fullname %>
                                </option>
                            </select>

                            <span class="text-danger cursor-pointer ml-1"
                                  ng-click="product.removeCustomer($index)" ng-if="product.customers.length > 1"
                            ><i class="fa fa-remove"></i></span>

                            <div>
                                <span class="btn-link cursor-pointer" ng-click="product.addCustomer()"
                                      ng-if="product.customers.length + 1 <= product.listCustomers.length"
                                >
                                    <i class="fa fa-plus"></i>Thêm khách hàng</span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.customers']">
                                    <strong><% errors['products.' + $index + '.customers'][0] %></strong>
                                </span>

                        </td>
                        <td class="text-center"><% customer.prepick_qty | number %></td>
                        <td>
                            <input class="form-control" type="number" ng-model="customer.qty">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer.' + $index + '.qty']">
                                    <strong><% errors['customer.' + $index + '.qty'][0] %></strong>
                                </span>
                        </td>

                        <td>
                            <select class="form-control select2-dynamic" ng-model="customer.unit_id" ng-change="updateStock(customer, product)">
                                <option ng-repeat="u in product.units" ng-value="u.unit_id" ng-selected="customer.unit_id == u.unit_id">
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
                                    ng-click="form.removeProduct($parent.$index)">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>
                    </tr>

                    <tr ng-repeat-end></tr>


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

@include('partials.modals.searchProduct')
