<style>
    .employee-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .employee-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="min-width: 350px">Tên hàng</th>
                            <th>Model</th>
                            <th>Mã hàng</th>
                            <th>
                                <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="chooseProduct(1)">
                                        <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tr ng-repeat="product in form.products">
                            <td class="text-center">
                                <% $index + 1 %>
                            </td>

                            <td><% product.name %></td>
                            <td><% product.model.name %></td>
                            <td><% product.code %></td>
                            <td class="text-center v-align-middle" ng-if="!show">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index, product)" >
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" ng-if="form.products.length == 0">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>

</div>


<div class="col-md-12">
    <div class="text-right">
        <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
            <i ng-if="!loading" class="fa fa-save"></i>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('warehouse_warning.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>

<style>
    #search-product-table_filter {
        display: none!important;
    }
</style>
<div class="modal fade" id="searchProduct1" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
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
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table1">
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

