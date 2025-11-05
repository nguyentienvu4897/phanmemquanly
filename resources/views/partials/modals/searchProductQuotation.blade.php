<style>
    #search-product-table_filter {
        display: none!important;
    }
</style>
<div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-40 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.product_types" data-placeholder="T/chất hàng hóa" multiple>
                                    <option value="" selected="selected">Tính chất hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" ng-value="product_type.value"><% product_type.name %></option>
                                </select>
                            </div>
                            <div class="w-40 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.product_cates" data-placeholder="Loại hàng hóa" multiple>
                                    <option value="" selected="selected">Loại hàng hóa</option>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>

                            <div class="w-40 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.brand_ids" data-placeholder="Thương hiệu" multiple>
                                    <option value="" selected="selected">Thương hiệu</option>
                                    <option ng-repeat="brand in brands" ng-value="brand.id"><% brand.name %></option>
                                </select>
                            </div>


                            <div class="w-40 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.manufacture_ids" data-placeholder="Hãng sản xuất" multiple>
                                    <option value="" selected="selected">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" ng-value="manufacture.id"><% manufacture.name %></option>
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
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.origin_id">
                                    <option value="">Xuất xứ</option>
                                    <option ng-repeat="origin in origins" value="<% origin.id %>"><% origin.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.scope_id" ng-change="changeScope(search)">
                                    <option value="">Lĩnh vực</option>
                                    <option ng-repeat="s in scopes" ng-value="s.id"><% s.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.chapter_id" ng-change="changeChapter(search)">
                                    <option value="">Chương</option>
                                    <option ng-repeat="s in availableChapter(search)" value="<% s.id %>">
                                        <% s.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.job_group_id" ng-change="changeJobGroup(search)">
                                    <option value="">Nhóm công việc</option>
                                    <option ng-repeat="s in availableJobGroup(search)" value="<% s.id %>">
                                        <% s.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.job_cluster_id" ng-change="changeJobCluster(search)">
                                    <option value="">Cụm công việc</option>
                                    <option ng-repeat="s in availableJobCluster(search)" value="<% s.id %>">
                                        <% s.name %></option>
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
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.group_id">
                                    <option value="">Nhóm hàng hóa</option>
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.group_id_use">
                                    <option value="">Dùng cho nhóm máy</option>
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-products-in-modal form-control"
                                        ng-model="search.product_id_use">
                                    <option value="">Dùng cho máy</option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_manufact_id">
                                    <option value="">Hãng xe</option>
                                    <option ng-repeat="v in vehicleManufacts" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_brand_id">
                                    <option value="">Loại xe</option>
                                    <option ng-repeat="v in vehicleBrands" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_model_id">
                                    <option value="">Model xe</option>
                                    <option ng-repeat="v in vehicleModels" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_life_id">
                                    <option value="">Đời xe</option>
                                    <option ng-repeat="v in vehicleLifes" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-model-in-modal form-control"
                                    ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <input class="form-control" placeholder="Tên hoặc mã" type="text"
                                       ng-model="search.name" my-enter="submitSearch()">
                            </div>

                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.check_in_stock">
                                    <option value="">Tồn kho</option>
                                    <option value="1">Còn tồn kho</option>
                                    <option value="2">Hết tồn kho</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-click="chooseProducts();">
                    Chọn</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

{{-- extend products --}}
<div class="modal fade" id="searchExtendProduct" tabindex="-1" role="dialog" aria-labelledby="searchExtendProductLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchExtendProductLabel" class="semi-bold">Danh sách thiết bị cần bảo dưỡng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <table class="table table-bordered no-more-tables table-head-border" id="search-extend-product-table">
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-click="chooseExtendProducts();">
                    Chọn</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

{{-- Thêm số lượng thiết bị --}}
<div class="modal fade" id="addQuantity" tabindex="-1" role="dialog" aria-hidden="true" >
    <div class="modal-dialog modal-lg" style="width: 30%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm số lượng cho thiết bị</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <p>Tên thiết bị: </p><p><% product_customer.product_no_sale_name || product_customer.product_name %> <br>
                        <span ng-if="product_customer.product_no_sale_name" style="font-weight: bold">Thiết bị tương đương: <% product_customer.product_name %></p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>Thương hiệu: </p><p><% product_customer.product_no_sale_name ? '' : product_customer.brand_name %></p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>Model: </p><p><% product_customer.product_no_sale_name ? '' : product_customer.model_name %></p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>Nhà cung cấp: </p><p><% product_customer.supplier_name %></p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>Loại thiết bị: </p><p><% product_customer.product_type_name %></p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>Số lượng hiện có: </p><p><% product_customer.qty %></p>
                </div>
                <div class="form-group">
                    <label class="form-label">Số lượng cần thêm</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" ng-model="add_quantity" type="number">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['add_quantity']">
                        <strong><% errors['add_quantity'][0] %></strong>
                    </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-click="updateQuantityProductCustomer(status_add_quantity)" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Cập nhật</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
