<style>
     #search-product-table_wrapper .row:first-child {
        display: none;
    }
    #search-product-table tbody .product-name {
        color: #007bff;
        text-decoration: underline;
        background-color: transparent;
        cursor: pointer;
    }
</style>
<div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>

            </div>
            <div class="modal-body modal-body-large">
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="searchProductQuery.product_type">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="searchProductQuery.product_cate">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                        <% product_cate.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="searchProductQuery.brand_id">
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="brand in brands" value="<% brand.id %>"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="searchProductQuery.group_id">
                                    <option value="">Nhóm hàng hóa</option>
                                    <option ng-repeat="group in groups" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="searchProductQuery.origin_id">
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
                                    ng-model="searchProductQuery.product_cate">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="searchProductQuery.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-model-in-modal form-control"
                                    ng-model="searchProductQuery.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Tên hoặc mã" type="text"
                                    ng-model="searchProductQuery.name">
                            </div>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-info h-100 w-100" ng-click="submitSearch()"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                        </div>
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
                        <th class="text-center v-align-middle">Nhóm</th>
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
