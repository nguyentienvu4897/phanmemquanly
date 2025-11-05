<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Thương hiệu</label>
                            <select class="form-control select2-dynamic" ng-model="form.brand_id" ng-change="form.changeBrand()">
                                <option value="">Chọn thương hiệu</option>
                                <option ng-repeat="m in brands" ng-value="m.id" ng-selected="form.brand_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hãng sản xuất</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hãng sản xuất..."
                                    ng-model="form.manufacture_name" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Gửi tới công ty</label>
                            <select class="form-control" ng-model="form.send_company_id" ng-change="getDeputy()">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="m in companies" value="<% m.id %>" ng-selected="form.send_company_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người nhận đơn hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người nhận đơn hàng..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người mua hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người mua hàng..."
                                    ng-value="form.buyer.info.fullname" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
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
                <div class="table-responsive basic-table">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Hàng hóa <span class="text-danger">(*)</span>
                                <button class="btn btn-link text-success p-0" style="font-size: 18px;" type="button" title="Chọn hàng hóa"
                                    ng-click="searchProduct()" ng-disabled="!form.brand_id">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                            <th rowspan="2" class="td-width-75">ĐVT</th>
                            <th colspan="4" class="td-width-350">Khách hàng <span class="text-danger">(*)</span></th>
                            <th rowspan="2" class="space-normal">Tổng SL đặt</th>
                            <th rowspan="2" class="space-normal">Giá niêm yết</th>
                            <th rowspan="2" class="space-normal">Tồn bán được</th>
                            <th rowspan="2" class="space-normal">Tồn kho đang về</th>
                            <th rowspan="2" class="space-normal">SL tối thiểu đặt mua</th>

                        </tr>
                        <tr>
                            <th class="td-width-350">Khách hàng <span class="text-danger">(*)</span></th>
                            <th class="td-width-100">SL <span class="text-danger">(*)</span></th>
                            <th class="td-width-125">Ngày cần <span class="text-danger">(*)</span></th>
                            <th class="td-width-200">Ghi chú </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" class="td-width-350">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Mã hàng: </b><% product.code %></div>
                                    <div><b>Model: </b> <% product.model.name %></div>
                                    <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                    <div ng-if="product.product_note">
                                        <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                    </div>
                                    <button type="button" class="btn btn-link btn-mini d-block"
                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>">
                                        <i class="fa fa-pencil"></i> <% product.note || "Ghi chú" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="product.showNote"
                                        ng-model="product.note" ng-blur="product.showNote = false">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)" ng-disabled="!form.brand_id" title="xóa dòng">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                                <td rowspan="<% product.rowspan %>">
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
                                <td colspan="4" class="p-0 border-none"></td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.sum_request_qty | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right">
                                    <% product.display_in_stock || '-' %>
                                </td>
                                <td rowspan="<% product.rowspan %>"></td>
                                <td rowspan="<% product.rowspan %>" class="text-right">
                                    <% product.display_min_buy_qty || '-' %>
                                </td>
                            </tr>

                            <tr ng-repeat="c in product.customers track by $index">
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Khách hàng" value="<% c.customer_code %> - <% c.customer_name %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="setCurrent(c);addCustomers()">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>


                                    <div class="d-flex justify-content-between mt-3">
                                        <div class="border-checkbox-section" title="Áp dụng" ng-if="$parent.$index == 0">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="applyAll<% $parent.$index +'.'+$index %>" ng-model="c.apply_all" ng-change="c.applyAll()" ng-disabled="!c.customer_id">
                                                <label class="border-checkbox-label color-black" for="applyAll<% $parent.$index +'.'+$index %>">AD tất cả</label>
                                            </div>
                                        </div>
                                        <button class="btn btn-link text-danger" type="button"
                                        ng-click="product.removeCustomer($index)" title="xóa dòng">

                                        <i class="fa fa-minus"></i>
                                    </button>
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.customer_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control" type="number" placeholder="SL" min="0" ng-model="c.request_qty" step="0.1">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.request_qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="td-width-125">
                                    <input class="form-control date" type="text" placeholder="Ngày cần" ng-model="c.date_needed" ng-change="c.autoFillDateNeed($parent.$index, $index)">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.date_needed'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <textarea class="form-control" placeholder="Ghi chú" ng-model="c.note"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="border-checkbox-section" title="Đặt tồn">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="order_company<% $index %>" ng-model="product.order_company">
                                            <label class="border-checkbox-label m-0" for="order_company<% $index %>">Đặt tồn kho</label>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input class="form-control" type="number" placeholder="SL" min="0" ng-model="product.order_company_request_qty" step="1" ng-disabled="!product.order_company">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.order_company_request_qty'][0] %></strong>
                                    </span>
                                </td>
                                <td colspan="2" class="text-center">
                                    <button class="btn btn-link" type="button" ng-click="product.addCustomer()">
                                        <i class="fa fa-plus"></i> Thêm khách hàng
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>

                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="11">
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
<div class="card" ng-if="form.department_approver_comment || form.approver_comment">
    <div class="card-header">
        <h4>Ghi chú duyệt</h4>
    </div>
    <div class="card-block">
        <div class="form-group" ng-if="form.department_approver_comment">
            <label>Trưởng phòng</label>
            <textarea class="form-control" rows="3" ng-model="form.department_approver_comment" disabled></textarea>
        </div>
        <div class="form-group" ng-if="form.approver_comment">
            <label>Phòng mua</label>
            <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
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
                            <div class="w-25 p-1" ng-if="! form.products[0].manufacture.id">
                                <select class="select2-in-modal form-control" ng-model="search.manufacture_id" >
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1" ng-if="form.products[0].manufacture.id">
                                <select class="select2-in-modal form-control" ng-disabled="form.products[0].manufacture.id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>" ng-selected="form.products[0].manufacture.id == manufacture.id">
                                        <% manufacture.name %></option>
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
                                <select class="select2-in-modal form-control"
                                        ng-model="search.product_cate">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                        <% product_cate.name %></option>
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
                                <select class="select2-model-in-modal form-control"
                                    ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>

                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.barcode">
                                    <option value="">Code đặt hàng</option>
                                    <option ng-repeat="c in barcodes" value="<% c.id %>"><% c.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Hàng hóa" type="text"
                                    ng-model="search.name">
                            </div>

                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.check_in_stock">
                                    <option value="">Tồn kho</option>
                                    <option value="1">Còn tồn kho</option>
                                    <option value="2">Hết tồn kho</option>
                                </select>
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

                        </div>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Hình ảnh</th>
                            <th class="text-center v-align-middle">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Model</th>
                            <th class="text-center v-align-middle">Mã</th>
                            <th class="text-center v-align-middle">Code đặt hàng</th>
                            <th class="text-center v-align-middle">Nhóm</th>
                            <th class="text-center v-align-middle">Ghi chú</th>
                            <th class="text-center v-align-middle">Loại hàng hóa</th>
                            <th class="text-center v-align-middle">Tồn bán được</th>
                            <th class="text-center v-align-middle">Tồn kho đang về</th>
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
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('rootOrderRequest.index') }}?_type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
