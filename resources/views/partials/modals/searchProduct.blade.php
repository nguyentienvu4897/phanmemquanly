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
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.product_type">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>

                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.brand_id"  ng-disabled="searchDisabled.brand_id">
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="brand in brands" value="<% brand.id %>" ng-selected="brand.id == searchDisabled.brand_id"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.origin_id" ng-disabled="searchDisabled.origin_id">
                                    <option value="">Xuất xứ</option>
                                    <option ng-repeat="origin in origins" value="<% origin.id %>"><% origin.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.scope_id" ng-change="changeScope(search)" ng-disabled="searchDisabled.scope_id">
                                    <option value="">Lĩnh vực</option>
                                    <option ng-repeat="s in scopes" ng-value="s.id"><% s.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.chapter_id" ng-change="changeChapter(search)" ng-disabled="searchDisabled.chapter_id">
                                    <option value="">Chương</option>
                                    <option ng-repeat="s in availableChapter(search)" value="<% s.id %>">
                                        <% s.name %></option>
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
                                    ng-model="search.job_group_id" ng-change="changeJobGroup(search)" ng-disabled="searchDisabled.job_group_id">
                                    <option value="">Nhóm công việc</option>
                                    <option ng-repeat="s in availableJobGroup(search)" value="<% s.id %>">
                                        <% s.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.job_cluster_id" ng-change="changeJobCluster(search)" ng-disabled="searchDisabled.job_cluster_id">
                                    <option value="">Cụm công việc</option>
                                    <option ng-repeat="s in availableJobCluster(search)" value="<% s.id %>">
                                        <% s.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.group_id" ng-disabled="searchDisabled.group_id">
                                    <option value="">Nhóm hàng hóa</option>
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.manufacture_id" ng-disabled="searchDisabled.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" ng-selected="searchDisabled.manufacture_id == manufacture.id" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-model-in-modal form-control"
                                    ng-model="search.model" ng-disabled="searchDisabled.model">
                                    <option value="">Model</option>
                                </select>
                            </div>


                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.check_in_stock" ng-disabled="searchDisabled.check_in_stock">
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
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.group_id_use" ng-disabled="searchDisabled.group_id_use">
                                    <option value="">Dùng cho nhóm máy</option>
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-products-in-modal form-control"
                                        ng-model="search.product_id_use" ng-disabled="searchDisabled.product_id_use">
                                    <option value="">Dùng cho máy</option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_manufact_id" ng-disabled="searchDisabled.vehicle_manufact_id">
                                    <option value="">Hãng xe</option>
                                    <option ng-repeat="v in vehicleManufacts" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_brand_id" ng-disabled="searchDisabled.vehicle_brand_id">
                                    <option value="">Loại xe</option>
                                    <option ng-repeat="v in vehicleBrands" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.vehicle_model_id" ng-disabled="searchDisabled.vehicle_model_id">
                                    <option value="">Model xe</option>
                                    <option ng-repeat="v in vehicleModels" value="<% v.id %>"><% v.name %></option>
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
                                        ng-model="search.vehicle_life_id" ng-disabled="searchDisabled.vehicle_life_id">
                                    <option value="">Đời xe</option>
                                    <option ng-repeat="v in vehicleLifes" value="<% v.id %>"><% v.name %></option>
                                </select>
                            </div>
                            <div class="w-40 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.product_cates" ng-disabled="searchDisabled.product_cates"
                                data-placeholder="Loại hàng hóa" multiple>
                                    <option value="" selected="selected">Loại hàng hóa</option>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1">
                                <input class="form-control" placeholder="Tên hoặc mã" type="text" ng-disabled="searchDisabled.name"
                                       ng-model="search.name" my-enter="submitSearch()">
                            </div>
                        </div>
                    </div>
                </div>

                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle td-width-75" ng-if="has_checkbox_all">
                                <a href="#" ng-click="pickAllRows()">Chọn</a>
                                |
                                <a href="#" class="text-danger" ng-click="removeAllRows()">Bỏ</a>
                            </th>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Ảnh</th>
                            <th class="text-center v-align-middle">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Model</th>
                            <th class="text-center v-align-middle">Mã</th>
                            <th class="text-center v-align-middle">Giá</th>
                            <th class="text-center v-align-middle">Định mức đàm phán giá</th>
                            <th class="text-center v-align-middle">Tồn</th>
                            <th class="text-center v-align-middle">Lưu ý</th>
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
