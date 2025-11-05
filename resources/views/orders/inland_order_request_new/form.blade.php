<div ng-if="expired">
    <div class="alert alert-danger background-danger">
        Luồng đặt hàng này đã hết hạn!
    </div>
</div>
<div class="row" ng-if="!expired">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ngày gửi đặt hàng</label>
                            <input class="form-control" type="text" value="<% form.created_at %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Người gửi đặt hàng</label>
                            <input class="form-control" type="text" value="<% form.creator %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Trưởng phòng duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Trưởng phòng duyệt..."
                                    ng-value="form.department_approver.info.fullname || form.department_approver.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                        ng-click="searchEmployeeModal('Duyệt yêu cầu đặt hàng')">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['department_approver_id']">
                                <strong><% errors['department_approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Người nhận đơn hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người nhận đơn hàng..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                        ng-click="searchEmployeeModal()" disabled>
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['approver_id']">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note">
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
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form)">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-block">
                <div class="row mb-3">
                    <div class="col-md-6" ng-if="!form.inland_order_notification_new_id && !form.id">
                        <select class="form-control select2-dynamic" ng-model="form.brand_id">
                            <option value="">Chọn thương hiệu</option>
                            <option ng-repeat="m in brands" ng-value="m.id" ng-selected="form.brand_id == m.id">
                                <% m.name %>
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6" ng-if="form.inland_order_notification_new_id || form.id">
                        <select class="form-control select2" disabled>
                            <option value="">Chọn thương hiệu</option>
                            <option ng-repeat="m in brands" ng-value="m.id" ng-selected="form.brand_id == m.id">
                                <% m.name %>
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select class="form-control select2" ng-model="form.inland_order_notification_new_id"
                            ng-disabled="notification" ng-change="setNotification()">
                            <option value="" ng-selected="!form.inland_order_notification_new_id">Người đang tổng hợp đơn hàng</option>
                            <option ng-repeat="n in validNotifications()" value="<% n.id %>" ng-selected="form.inland_order_notification_new_id == n.id">
                                <% n.employee_create.info.fullname %> - <% n.brand.name %> - <% n.manufacture ? n.manufacture.name : '' %> - <% n.expired_date | date:'dd/MM/yyyy' %>
                            </option>
                        </select>
                    </div>
                </div>
                <div class="border p-2 mb-3" ng-if="form.inland_order_notification_new_id">
                    <div><b>Người tổng hợp: </b><% form.notification.employee_create.info.fullname %></div>
                    <div><b>Mua cho thương hiệu: </b><% form.notification.brand.name %></div>
                    <div><b>Ngày hết hạn: </b><% form.notification.expired_date | date:'dd/MM/yyyy' %></div>
                    <div ng-if="form.notification.details">
                        <b>Chi tiết: </b><span ng-bind-html="trustAsHtml(form.notification.details)"></span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Code đặt hàng</th>
                            <th>Mã hàng</th>
                            <th>ĐVT</th>
                            <th>Giá công bố của công ty</th>
                            <th>SL tồn</th>
                            <th>Khách hàng <span class="text-danger">(*)</span></th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()" ng-disabled="!form.brand_id">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td>
                                    <div><% product.product_name %></div>
                                    <div ng-if="product.product_note">
                                        <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                    </div>
                                    <button type="button" class="btn btn-link btn-mini d-block" ng-if="product.has_recipe" ng-click="showRecipe(product)">
                                        Đặt theo mã lẻ
                                    </button>
                                    <button type="button" class="btn btn-link btn-mini d-block"
                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>">
                                        <i class="fa fa-pencil"></i> <% product.note || "Ghi chú" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="product.showNote"
                                        ng-model="product.note" ng-blur="product.showNote = false">
                                </td>
                                <td><% product.model.name %></td>
                                <td><% product.all_barcodes %></td>
                                <td><% product.code %></td>
                                <td>
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.unit_id']">
                                        <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td><% product.price | number %></td>
                                <td class="text-center">
                                    <% product.display_in_stock || '-' %>
                                </td>
                                <td style="width: 500px;">
                                    <div ng-repeat="c in product.customers" class="d-flex mb-1">
                                        <div style="width: 565px" class="d-flex">
                                            <div class="px-1" style="width: 275px">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Khách hàng"
                                                        ng-value="c.customer_name" disabled>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" ng-click="setCurrent(c);addCustomers()">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $parent.$index + '.details.' + $index + '.customer_id']">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.details.' + $index + '.customer_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <div class="px-1" style="width: 90px">
                                                <input class="form-control" type="number" placeholder="SL" min="0" ng-model="c.qty" step="1">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $parent.$index + '.details.' + $index + '.qty']">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </div>
                                            <div class="px-1" style="width: 100px">
                                                <input class="form-control date" type="text" placeholder="Ngày cần" ng-model="c.date_needed">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $parent.$index + '.details.' + $index + '.date_needed']">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.details.' + $index + '.date_needed'][0] %></strong>
                                                </span>
                                            </div>
                                            <div class="px-1" style="width: 100px">
                                                <input class="form-control" type="text" placeholder="Ghi chú" ng-model="c.note">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $parent.$index + '.details.' + $index + '.note']">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.details.' + $index + '.note'][0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div style="width: 35px" class="text-center">
                                            <button class="btn btn-link text-danger" ng-click="product.removeCustomer($index)">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button class="btn btn-link" type="button" ng-click="product.addCustomer()">
                                        <i class="fa fa-plus"></i> Thêm khách hàng
                                    </button>
                                    <div class="border-top d-flex py-1">
                                        <div class="w-75 px-1"><b>Tổng cộng:</b></div>
                                        <div class="w-25 px-1"><% product.sum_qty %></div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.details']">
                                        <strong><% errors['products.' + $index + '.details'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)" ng-disabled="!form.brand_id">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="10">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" disabled>
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="brand in brands" value="<% brand.id %>" ng-selected="form.brand_id == brand.id"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.group_id">
                                    <option value="">Nhóm hàng hóa</option>
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.origin_id">
                                    <option value="">Xuất xứ</option>
                                    <option ng-repeat="origin in origins" value="<% origin.id %>"><% origin.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-success h-100 w-100" ng-click="resetSearchProduct()"><i class="fa fa-list" aria-hidden="true"></i> Tất cả</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.product_type">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>

                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.product_cate">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                        <% product_cate.name %></option>
                                </select>
                            </div>

                            <div class="w-25 p-1">
                                <select class="select2-model-in-modal form-control"
                                    ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Mã hàng hóa" type="text"
                                    ng-model="search.code">
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Tên hàng hóa" type="text"
                                    ng-model="search.name">
                            </div>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-info h-100 w-100" ng-click="submitSearch()"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.barcode">
                                    <option value="">Code đặt hàng</option>
                                    <option ng-repeat="c in barcodes" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Hãng sản xuất</th>
                            <th class="text-center v-align-middle">Model</th>
                            <th class="text-center v-align-middle">Mã</th>
                            <th class="text-center v-align-middle">Code đặt hàng</th>
                            <th class="text-center v-align-middle">Nhóm</th>
                            <th class="text-center v-align-middle">Ghi chú</th>
                            <th class="text-center v-align-middle">Loại hàng hóa</th>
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
<div class="modal fade" id="recipeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold"><% show_recipe.product_name %></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="mb-2">Công thức 1 <% show_recipe.units[0].name %> <% show_recipe.product_name %>:</div>
                <div ng-if="loading.recipe"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu</div>
                <table class="table table-bordered no-more-tables table-head-border" ng-if="!loading.recipe">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Mã</th>
                            <th>SL</th>
                            <th>ĐVT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="r in show_recipe.recipes">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% r.product_name %></td>
                            <td><% r.code %></td>
                            <td class="text-center"><% r.qty | number %></td>
                            <td><% r.units[0].name %></td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal" ng-click="addByRecipe(show_recipe)">
                    <i class="fa fa-check"></i> Đặt mã lẻ
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchCustomer')
@include('partials.modals.searchEmployee')
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(6)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('orderRequest.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
