<div class="modal fade" id="searchProductWarranty" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <select class="select2-in-modal form-control"
                                    ng-model="searchProduct.type">
                                <option value="">Loại hợp đồng / đơn hàng</option>
                                <option ng-repeat="product_type in types" value="<% product_type.value %>">
                                    <% product_type.name %></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="searchProduct.type == 1">
                        <div class="form-group">
                            <select class="select2-in-modal form-control"
                                    ng-model="searchProduct.contract_type"
                                    ng-change="getContracts()">
                                <option value="">Kiểu hợp đồng</option>
                                <option ng-repeat="o in contractOptions" value="<% o.value %>">
                                    <% o.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12" ng-if="searchProduct.type == 1 && searchProduct.contract_type">
                        <div class="form-group">
                            <select class="select2-in-modal form-control" id="search_contracts"
                                    ng-model="searchProduct.contract_id">
                                <option value="">Chọn hợp đồng</option>
                                <option ng-repeat="o in contracts" value="<% o.id %>">
                                    <% o.code %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6"  ng-if="searchProduct.type == 2">
                        <div class="form-group">
                            <select class="select2-in-modal form-control"
                                    ng-model="searchProduct.order_type"
                                    ng-change="getContracts()">
                                <option value="">Kiểu đơn hàng</option>
                                <option ng-repeat="o in ordersOptions" value="<% o.value %>">
                                    <% o.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12" ng-if="searchProduct.type == 2 && searchProduct.order_type">
                        <div class="form-group">
                            <select class="select2-in-modal form-control" id="search_orders"
                                    ng-model="searchProduct.order_id">
                                <option value="">Chọn đơn hàng</option>
                                <option ng-repeat="o in orders" value="<% o.id %>">
                                    <% o.code %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <input class="form-control" placeholder="Mã hàng hoặc tên hàng" ng-model="searchProduct.product_name">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button class="btn btn-primary" type="button" ng-disabled="!searchProduct.contract_id || searchProduct.order_id" ng-click="searchProducts()">Tìm kiếm</button>
                    </div>

                </div>
                <table class="mt-3 table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                    <tr>
                        <th class="text-center v-align-middle">STT</th>
                        <th class="text-center v-align-middle">Tên hàng hóa</th>
                        <th class="text-center v-align-middle">Model</th>
                        <th class="text-center v-align-middle">Mã</th>
                        <th class="text-center v-align-middle">Số HĐ / Đơn hàng</th>
                        <th class="text-center v-align-middle">Ngày xuất hàng</th>
                        <th class="text-center v-align-middle">Thời gian bảo hành</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="product in products track by $index" ng-click="selectProduct(product)" class="pointer-event">
                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                        <td><% product.name %></td>
                        <td><% product.model_name %></td>
                        <td><% product.code %></td>
                        <td><% product.contract_code %></td>
                        <td><% product.pe_created_at %></td>
                        <td><% product.guarantee %> <% product.guarantee_type %></td>
                    </tr>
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

