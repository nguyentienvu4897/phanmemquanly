
    <div class="modal modal-product fade" id="customerProductModal" role="dialog" aria-hidden="true" tabindex="-1" style="overflow-y: hidden;">
            <div class="modal-dialog" style="min-width: 90%; ">
                <div class="modal-content" >
                    <div class="modal-header d-flex justify-content-between align-items-center">
                        <h4 class="semi-bold">Danh mục trang thiết bị hiện có của khách hàng</h4>
                        <button type="button" class="btn btn-info" ng-if="form.customer_id" ng-click="addServiceCustomer()"><i class="fa fa-plus"></i> &nbsp;Thêm danh sách trang thiết bị khách hàng</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="d-flex float-right">
                                            <div class="form-group custom-group mr-2" style="width: 350px">
                                                <input class="form-control" type="text" ng-model="formSearchProduct" placeholder="Mã/Model/Tên thiết bị" ng-disabled="! form.customer.id">
                                            </div>
                                            <div class="button-tool mr-2">
                                                <button class="btn btn-info"
                                                    ng-click="getListCustomerProducts(1)" ng-disabled="! form.customer.id">
                                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                                    <i class="fa fa-spinner fa-spin"
                                                        ng-if="loading.search"></i>
                                                    Lọc
                                                </button>
                                            </div>
                                            <div class="button-tool">
                                                <button class="btn btn-success refresh-button mr-1" ng-click="clearListCustomerProduct()" ng-disabled="!form.customer.id"><i class="fa fa-refresh"></i></button>
                                            </div>
                                        </div>
                                        <div class="table-responsive basic-table" style="max-height: calc(100vh - 250px);">
                                            <table class="table table-bordered no-more-tables table-head-border" id="searchServiceProductCustomer">
                                            <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th>Tên hàng hóa <span class="text-danger">(*)</span></th>
                                                    <th>Thương hiệu</th>
                                                    <th>Model</th>
                                                    <th style="white-space: normal;">Số BBBGNT hoặc BBXNCV</th>
                                                    <th>Nhà cung cấp</th>
                                                    <th>Số lượng</th>
                                                    <th>Serial</th>
                                                    <th>Loại trang thiết bị</th>
                                                    <th>Nguyên nhân lỗi <span class="text-danger">(*)</span></th>
                                                </tr>
                                            </thead>
                                                <tr ng-repeat="product in form.customer_products track by $index">
                                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                                    <td class="cursor-pointer" style="white-space: normal;" ng-click="productCustomerName(product)"><% product.product_no_sale_name || product.product_name %>
                                                    <br>
                                                        <span ng-if="product.product_no_sale_name" style="font-weight: bold">Thiết bị tương đương: <% product.product_name %></span>
                                                    </td>
                                                    <td><% product.product_no_sale_name ? '' : product.brand_name %></td>
                                                    <td><% product.product_no_sale_name ? '' : product.model_name %></td>
                                                    <td style="white-space: normal;"><% product.product_no_sale_name ? '' : product.handover_acceptance_record_code %></td>
                                                    <td style="white-space: normal;"><% product.supplier_name %></td>
                                                    <td class="text-right" style="white-space: nowrap;"><% product.qty | number %><a href="javascipt:void(0);" style="display: block;font-style: italic;" ng-click="addQuantity(product)">Thêm số lượng</a></td>
                                                    <td style="white-space: normal;"><% product.serial_names %></td>
                                                    <td style="white-space: normal;"><% product.product_type_name %></td>
                                                    <td class="v-align-middle td-width-200">
                                                        <select multiple class="form-control device_errors device_error_<% $index %>" ng-model="product.device_error_id" ng-select2-in-modal ng-disabled="show">
                                                            <option ng-repeat="s in product.device_errors" value="<% s.id %>" ng-selected="arrayInclude(product.device_error_id, s.id)"><% s.name %></option>
                                                        </select>
                                                        <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['products.' + $index + '.device_error_id']">
                                                            <strong><% errors['products.' + $index + '.device_error_id'][0] %></strong>
                                                        </span>
                                                        @if (auth()->user()->can('Thêm dịch vụ'))
                                                            <button type="button" class="btn btn-link btn-mini d-block product-note"    ng-if="!show"
                                                                    ng-click="openModalCreateDeviceError(product)" >
                                                                <i class="fa fa-plus"></i> Thêm nhanh
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr ng-if="form.customer_products.length == 0">
                                                    <td colspan="9"> Không có dữ liệu </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="text-right mt-2">
                                            <ul uib-pagination ng-change="pageChangedProductList()" total-items="total_product_items" ng-model="current.page_product" max-size="10"
                                                class="pagination-sm" boundary-links="true" items-per-page="per_page_product" previous-text="‹" next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Đóng</button>
                    </div>
                </div>
            </div>
    </div>

<div class="modal modal-service fade" id="oldEquipment" role="dialog" aria-labelledby="oldEquipment"
        aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold" ng-if="!title_update_product">Thêm mới trang thiết bị</h4>
                <h4 id="searchProductLabel" class="semi-bold" ng-if="title_update_product">Cập nhật thông tin thiết bị</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Danh sách thiết bị</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2-in-modal" ng-model="form.customer_service">
                        <option value="">Chọn danh sách trang thiết bị</option>
                        <option value="1">
                            Thiết bị mua của Tân Phát CC
                        </option>
                        <option value="2">
                            Thiết bị mua NCC khác
                        </option>
                    </select>
                    <div ng-if="form.customer_service == 1">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['customer_service']">
                            <strong><% errors2['customer_service'][0] %></strong>
                        </span>
                    </div>
                    <div ng-if="form.customer_service == 2">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['customer_service']">
                            <strong><% errors3['customer_service'][0] %></strong>
                        </span>
                    </div>
                </div>
                <div ng-if="form.customer_service == 1">
                    <div class="form-group">
                        <label class="form-label">Trang thiết bị</label>
                        <span class="text-danger">(*)</span>
                        <div class="input-group mb-0">
                            <input type="text" class="form-control" placeholder="Trang thiết bị"
                                    ng-value="selectedProduct.name" disabled>
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" ng-click="searchProductCustomer()">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['product_id']">
                            <strong><% errors2['product_id'][0] %></strong>
                        </span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ngày xuất hàng</label>
                        <div class="input-group mb-0">
                            <input class="form-control date" type="text" ng-model="form2.product_export_date">
                            <span class="input-group-btn">
                                    <button class="btn btn-default" type="button">
                                        <i class="fa fa-calendar"></i>
                                    </button>
                                </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors2 && errors2.product_export_date">
                                <strong><% errors2.product_export_date[0] %></strong>
                            </span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Số lượng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" ng-model="form2.qty" type="number">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['qty']">
                            <strong><% errors2['qty'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Địa điểm sử dụng</label>
                        <span class="text-danger">(*)</span>
                        <textarea class="form-control" ng-model="form2.used_place"></textarea>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors2 && errors2['used_place']">
                            <strong><% errors2['used_place'][0] %></strong>
                        </span>
                    </div>
                </div>
                <div ng-if="form.customer_service == 2">
                    <div class="border-checkbox-group border-checkbox-group-primary">
                        <input class="border-checkbox" type="checkbox" id="product_no_sale" ng-model="form3.product_no_sale">
                        <label class="border-checkbox-label m-0" for="print_short">Hàng công ty không bán</label>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Trang thiết bị</label>
                        <span class="text-danger">(*)</span>

                        <input class="form-control" ng-model="form3.product_no_sale_name" type="text" ng-if="form3.product_no_sale">

                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['product_no_sale_name']">
                                <strong><% errors3['product_no_sale_name'][0] %></strong>
                                </span>

                        <div class="input-group mb-0" ng-if="! form3.product_no_sale">
                            <input type="text" class="form-control" placeholder="Trang thiết bị"
                                    ng-value="selectedProduct.name" disabled>
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" ng-click="searchProductCustomer()">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>

                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['product_id']">
                            <strong><% errors3['product_id'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số lượng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" ng-model="form3.qty" type="number">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['qty']">
                            <strong><% errors3['qty'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group" ng-if="form3.product_no_sale">
                        <label class="form-label">Hàng công ty tương đương</label>
                        <span class="text-danger">(*)</span>

                        <div class="input-group mb-0">
                            <input type="text" class="form-control" placeholder="Hàng công ty tương đương"
                                    ng-value="selectedProductEquivalent.name" disabled>
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" ng-click="searchProductEquivalent()">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>

                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && error3['product_equivalent_id']">
                                <strong><% errors3['product_equivalent_id'][0] %></strong>
                                </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nhà cung cấp</label>
                        <select class="form-control select2-in-modal" ng-model="form3.supplier_id">
                            <option value="">Chọn NCC</option>
                            <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form3.supplier_id">
                                <% s.fullname %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['supplier_id']">
                            <strong><% errors3['supplier_id'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Địa điểm sử dụng</label>
                        <textarea class="form-control" ng-model="form3.used_place"></textarea>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['used_place']">
                            <strong><% errors3['used_place'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tình trạng thiết bị</label>
                        <select class="form-control" ng-model="form3.status">
                            <option value="">Chọn tình trạng</option>
                            <option value="<% o.value %>" ng-repeat="o in statusOptions"><% o.title %></option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['status']">
                            <strong><% errors3['status'][0] %></strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Thời gian sử dụng</label>
                        <input class="form-control" ng-model="form3.used_time" type="number">
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors3 && errors3['used_time']">
                            <strong><% errors3['used_time'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
                <button ng-if="form.customer_service == 1" type="button" class="btn btn-success" ng-click="submitOldEquipment()" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Lưu lại</button>
                <button ng-if="form.customer_service == 2" type="button" class="btn btn-success" ng-click="submitExternalEquipment()" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Lưu lại</button>
            </div>
        </div>
    </div>
</div>

