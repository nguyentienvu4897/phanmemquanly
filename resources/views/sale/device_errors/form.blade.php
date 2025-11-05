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
        <div class="card" style="margin-bottom: 10px">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại công việc / lỗi</label>
                            <select class="form-control btn-blank" ng-model="form.type" ng-disabled="show" ng-change="changeType(form)">
                                <option ng-repeat="t in types" ng-value="t.value"
                                        ng-selected="form.type == t.value"><% t.name %></option>
                            </select>

                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['type']">
                                <strong><% errors['type'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên công việc / Tình trạng lỗi</label>
                            <input class="form-control" type="text" ng-model="form.name" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['name']">
                                <strong><% errors['name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Định mức công</label>
                            <input type="text" class="form-control" only-number ng-model="form.recipe_work_norm" ng-disabled="show" decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['recipe_work_norm']">
                                <strong><% errors['recipe_work_norm'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hệ số giá bán dịch vụ</label>
                            <input class="form-control" type="text" ng-model="company.coefficient_price_service" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Định mức giảm giá(%)</label>
                            <input class="form-control" type="text" ng-model="form.discount_rate" ng-disabled="show" >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Công kỹ thuật</label>
                            <input type="text" class="form-control" ng-value="form.engineering_work | number" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Đơn giá công kỹ thuật</label>
                            <input class="form-control" type="text" ng-value="company.work_price | number" disabled >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Đơn giá bán</label>
                            <input type="text" class="form-control" ng-model="form.price" ng-disabled="show">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hệ số công nghệ</label>
                            <input type="text" class="form-control" ng-model="form.benefit_coefficient" ng-disabled="show" only-number decimal-upto-2="2">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['benefit_coefficient']">
                                <strong><% errors['benefit_coefficient'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Áp dụng cho thiết bị  <span class="text-danger">(*)</span></h4>
                <button ng-if="!show" type="button" class="btn btn-primary" ng-click="chooseProduct(1)"><i class="fa fa-search"></i> &nbsp;Thiết bị</button>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="min-width: 350px">Tên thiết bị</th>
                            <th>Hãng sản xuất</th>
                            <th>Model</th>
                            <th>Mã</th>
                            <th>Code đặt hàng</th>
                            <th>Nhóm</th>
                            <th ng-if="!show"></th>
                        </tr>
                        </thead>
                        <tr ng-repeat="product in form.products">
                            <td class="text-center">
                                <% $index + 1 %>
                            </td>

                            <td><% product.name %></td>
                            <td><% product.manufacture.name %></td>
                            <td><% product.model.name %></td>
                            <td><% product.code %></td>
                            <td><% product.order_code.name %></td>
                            <td><% product.group_name %></td>

                            <td class="text-center v-align-middle" ng-if="!show">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index, product)" >
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8" ng-if="form.products.length == 0">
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
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Dịch vụ sửa chữa (Hệ số giá bán dịch vụ thuê ngoài: <% company.coefficient_price_service_outsource | number%>)</h4>
                        <button ng-if="!show" type="button" class="btn btn-primary" ng-click="chooseCosts.open()"><i class="fa fa-search"></i> &nbsp;Dịch vụ sửa chữa</button>
                    </div>
                    <div class="card-block">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th style="width: 60px">STT</th>
                                    <th style="min-width: 350px">Tên dịch vụ</th>
                                    <th>Giá vốn</th>
                                    <th>Giá dịch vụ</th>
                                    <th ng-if="!show"></th>
                                </tr>
                                </thead>
                                <tr ng-repeat="cost in form.costs">
                                    <td class="text-center">
                                        <% $index + 1 %>
                                    </td>
                                    <td><% cost.name %></td>
                                    <td>
                                        <input class="form-control is-number text-right"
                                                type="text" ng-model="cost.price" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert"  ng-if="errors && errors['costs.' + $index + '.price']">
                                                    <strong><% errors['costs.' + $index + '.price'][0] %></strong>
                                                    </span>
                                    </td>

                                    <td>
                                        <input class="form-control is-number text-right"
                                                type="text" ng-model="cost.price_service" ng-disabled="show">
                                    </td>
                                    <td class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeCost($index)" >
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" ng-if="form.costs.length == 0">
                                        Không có dữ liệu
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['costs']"><strong><% errors['costs'][0] %></strong>
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Vật tư thay thế</h4>
                        <button ng-if="!show" type="button" class="btn btn-primary" ng-click="chooseProduct(2)"><i class="fa fa-search"></i> &nbsp;Vật tư thay thế</button>
                    </div>
                    <div>
                        <div class="card-block">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th style="width: 60px">STT</th>
                                        <th>Tên vật tư</th>
                                        <th>Hãng sản xuất</th>
                                        <th>Model</th>
                                        <th>Mã</th>
                                        <th>Code đặt hàng</th>
                                        <th>Nhóm</th>
                                        <th ng-if="!show"></th>
                                    </tr>
                                    </thead>
                                    <tr ng-repeat="productRep in form.productReplacements">
                                        <td class="text-center">
                                            <% $index + 1 %>
                                        </td>

                                        <td><% productRep.name %></td>
                                        <td><% productRep.manufacture.name %></td>
                                        <td><% productRep.model.name %></td>
                                        <td><% productRep.code %></td>
                                        <td><% productRep.order_code.name %></td>
                                        <td><% productRep.group_name %></td>
                                        <td class="text-center v-align-middle" ng-if="!show">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                    ng-click="form.removeProductReplacement($index)" >
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" ng-if="form.productReplacements.length == 0">
                                            Không có dữ liệu
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['productReplacements']"><strong><% errors['productReplacements'][0] %></strong>
                        </span>
                    </div>

                </div>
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
        <a href="{{ route('deviceErrors.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>


<div class="modal fade" id="searchProduct1" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="d-flex">
                    <div class="w-100">
                        <div class="w-100 d-flex">
                            <div class="p-1 form-group custom-group" style="width: 30%">
                                <label>Thương hiệu</label>
                                <select multiple="multiple" class="select2-in-modal form-control" ng-model="search.brand_ids">
                                    <option ng-repeat="brand in brands" value="<% brand.id %>"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="p-1 form-group custom-group" style="width: 30%">
                                <label>Nhóm hàng hóa</label>
                                <select multiple="multiple" class="select2-in-modal form-control"
                                        ng-model="search.group_ids">
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1 form-group custom-group">
                                <label>Hãng sản xuất</label>
                                <select class="select2-in-modal form-control" ng-model="search.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1 form-group custom-group">
                                <label>Xuất xứ</label>
                                <select class="select2-in-modal form-control"
                                        ng-model="search.origin_id">
                                    <option value="">Xuất xứ</option>
                                    <option ng-repeat="origin in origins" value="<% origin.id %>"><% origin.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="w-100">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Tính chất hàng hóa</label>
                                <select multiple="multiple" class="select2-in-modal form-control"
                                        ng-model="search.product_types">
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Loại hàng hóa</label>
                                <select multiple="multiple" class="select2-in-modal form-control"
                                        ng-model="search.product_cates">
                                    <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                        <% product_cate.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Model</label>
                                <select class="select2-model-in-modal form-control"
                                        ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Mã hàng hóa</label>
                                <input class="form-control" placeholder="Mã hàng hóa" type="text"
                                       ng-model="search.code">
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Tên hàng hóa</label>
                                <input class="form-control" placeholder="Tên hàng hóa" type="text"
                                       ng-model="search.name">
                            </div>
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
                <div class="d-flex w-100 justify-content-center">
                    <div class="p-1 pb-2">
                        <button class="btn btn-info h-100 w-100 p-2" ng-click="submitSearch()"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                    </div>
                    <div class="p-1 pb-2">
                        <button class="btn btn-success h-100 w-100 p-2" ng-click="resetSearchProduct()"><i class="fa fa-list" aria-hidden="true"></i> Tất cả</button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table1">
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
                <button type="button" class="btn btn-primary" ng-click="chooseProducts();">
                    Chọn</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="searchProduct2" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="d-flex">
                    <div class="w-100">
                        <div class="w-100 d-flex">
                            <div class="p-1 form-group custom-group" style="width: 30%">
                                <label>Thương hiệu</label>
                                <select multiple="multiple" class="select2-in-modal form-control" ng-model="search.brand_ids">
                                    <option ng-repeat="brand in brands" value="<% brand.id %>"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="p-1 form-group custom-group" style="width: 30%">
                                <label for="">Nhóm hàng hóa</label>
                                <select multiple="multiple" class="select2-in-modal form-control"
                                        ng-model="search.group_ids">
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1 form-group custom-group">
                                <label>Hãng sản xuất</label>
                                <select class="select2-in-modal form-control" ng-model="search.manufacture_id">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-20 p-1 form-group custom-group">
                                <label>Xuất xứ</label>
                                <select class="select2-in-modal form-control"
                                        ng-model="search.origin_id">
                                    <option value="">Xuất xứ</option>
                                    <option ng-repeat="origin in origins" value="<% origin.id %>"><% origin.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="w-100">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Tính chất hàng hóa</label>
                                <select multiple="multiple" class="select2-in-modal form-control"
                                        ng-model="search.product_types">
                                    <option value="">Tính chất hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Loại hàng hóa</label>
                                <select multiple="multiple" class="select2-in-modal form-control"
                                        ng-model="search.product_cates">
                                    <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                        <% product_cate.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Model</label>
                                <select class="select2-model-in-modal form-control"
                                        ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Mã hàng hóa</label>
                                <input class="form-control" placeholder="Mã hàng hóa" type="text"
                                       ng-model="search.code">
                            </div>
                            <div class="w-25 p-1 form-group custom-group">
                                <label>Tên hàng hóa</label>
                                <input class="form-control" placeholder="Tên hàng hóa" type="text"
                                       ng-model="search.name">
                            </div>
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
                <div class="d-flex justify-content-center">
                    <div class="p-1 pb-2">
                        <button class="btn btn-info h-100 w-100 p-2" ng-click="submitSearch()"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                    </div>
                    <div class="p-1 pb-2">
                        <button class="btn btn-success h-100 w-100 p-2" ng-click="resetSearchProduct()"><i class="fa fa-list" aria-hidden="true"></i> Tất cả</button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table2">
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
                <button type="button" class="btn btn-primary" ng-click="chooseProductReplacements();">
                    Chọn</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

