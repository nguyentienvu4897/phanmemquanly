<div ng-controller="DeviceError">
    <div class="modal fade" id="createDeviceError"
        tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="createDeviceErrorForm">
            @csrf
            <div class="modal-dialog" style="min-width: 90%;">
                <div class="modal-content" >
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm nguyên nhân</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card" style="margin-bottom: 10px">
                                    <div class="card-header">
                                        <h4>Thông tin chung</h4>
                                    </div>
                                    <div class="card-block">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="form-label required-label">Loại công việc / lỗi</label>
                                                    <select class="form-control btn-blank" ng-model="form.type">
                                                        <option value="">Chọn loại công việc / lỗi</option>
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
                                                    <input class="form-control" type="text" ng-model="form.name">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['name']">
                                                        <strong><% errors['name'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="form-label required-label">Định mức công</label>
                                                    <input type="text" class="form-control" only-number ng-model="form.recipe_work_norm" decimal-upto-2="2">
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
                                                    <label class="form-label">Định mức đàm phán giá(%)</label>
                                                    <input class="form-control" type="text" ng-model="form.discount_rate" >
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="form-label">Công kỹ thuật</label>
                                                    <input type="text" class="form-control" ng-value="(form.engineering_work || 0) | number" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="form-label">Đơn giá công kỹ thuật</label>
                                                    <input class="form-control" type="text" ng-value="(company.work_price || 0) | number" disabled >
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="form-label">Đơn giá bán</label>
                                                    <input type="text" class="form-control" ng-model="form.price">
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


                                                </tr>
                                                <tr>
                                                    <td colspan="7" ng-if="form.products.length == 0">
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
                            <div class="col-md-12">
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
                                                                type="text" ng-model="cost.price_service">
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
                            <div class="col-md-12">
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-click="submit()" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                        <button type="button" class="btn btn-danger" ng-click="cancel()" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="searchProduct1" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel" aria-hidden="true">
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
    <div class="modal fade" id="searchProduct2" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel" aria-hidden="true">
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
                                    <label for="">Thương hiệu</label>
                                    <select multiple="multiple" class="select2-in-modal form-control" ng-model="search.brand_ids">
                                        <option value="">Thương hiệu</option>
                                        <option ng-repeat="brand in brands" value="<% brand.id %>"><% brand.name %></option>
                                    </select>
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Nhóm hàng hóa</label>
                                    <select multiple="multiple" class="select2-in-modal form-control"
                                            ng-model="search.group_ids">
                                        <option value="">Nhóm hàng hóa</option>
                                        <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                    </select>
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Hãng sản xuất</label>
                                    <select class="select2-in-modal form-control" ng-model="search.manufacture_id">
                                        <option value="">Hãng sản xuất</option>
                                        <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                            <% manufacture.name %></option>
                                    </select>
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Xuất xứ</label>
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
                                    <label for="">Tính chất hàng hóa</label>
                                    <select multiple="multiple" class="select2-in-modal form-control"
                                            ng-model="search.product_types">
                                        <option value="">Tính chất hàng hóa</option>
                                        <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                            <% product_type.name %></option>
                                    </select>
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Loại hàng hóa</label>
                                    <select multiple="multiple" class="select2-in-modal form-control"
                                            ng-model="search.product_cates">
                                        <option value="">Loại hàng hóa</option>
                                        <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                            <% product_cate.name %></option>
                                    </select>
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Model</label>
                                    <select class="select2-model-in-modal form-control"
                                            ng-model="search.model">
                                        <option value="">Model</option>
                                    </select>
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Mã hàng hóa</label>
                                    <input class="form-control" placeholder="Mã hàng hóa" type="text"
                                        ng-model="search.code">
                                </div>
                                <div class="w-25 p-1">
                                    <label for="">Tên hàng hóa</label>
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
</div>

@include('sale.device_errors.DeviceError')

<script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>
<script>
    app.controller('DeviceError', function ($scope, Data) {
        $scope.loading = false;
        $scope.departments = @json(\App\Model\Common\Department::getForSelect());
        $scope.form = new DeviceError({}, {scope: $scope});
        $scope.form.employee_request = "{{auth()->user()->info->fullname}}";
        $scope.arrayInclude = arrayInclude;
        $scope.errorGroups = @json(\App\Model\Sale\DeviceErrorGroup::getForSelect());
        $scope.company = @json($company);

        $scope.$on('getData', function() {
            newValue = Data.getProduct();
            if (newValue) {
                sendRequest({
                    type: 'GET',
                    url: `/admin/products/${newValue.product_id}/getData`,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.products = [response.data];
                            $scope.$apply();
                        }
                    }
                }, $scope);
            }
        });

        /// 17/09
        $scope.types = @json(\App\Model\Sale\DeviceError::TYPES);

        // chọn cost
        $scope.chooseCosts = new BaseSearchModal({
            title: "Dịch vụ sửa chữa",
            ajax: {
                url: "{!! route('cost.searchData') !!}",
                data: function (d, context) {
                    DatatableSearchModal.mergeSearch(d, context);
                    d.status = 1;
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT", width: '50px', class: 'text-center'},
                {data: 'name', title: "Tên dịch vụ"},
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên dịch vụ"},
            ]
        }, function(obj) {
            $scope.addCost(obj);
        });


        $scope.addCost = function(cost) {
            let used = $scope.form.costs.find(val => val.id == cost.id);
            if (used) {
                toastr.warning('Đã tồn tại');
                $scope.$applyAsync();
            } else {
                sendRequest({
                    type: 'GET',
                    url: `/admin/accounting/costs/${cost.id}/getData`,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.addCost(response.data);
                            toastr.success('Thêm thành công');

                            console.log( $scope.form.costs);
                        }
                        $scope.$apply();
                    }
                });
            }
        };
        // end chọn cost


        // chọn product

        $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
        $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
        $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
        $scope.origins = @json(\App\Model\Product\Origin::getForSelect());
        $scope.groups = @json(\App\Model\Product\Group::getForSelect());
        $scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
        $scope.barcodes =  @json(\App\Model\Product\Barcode::getForSelect());
        $scope.cates = cates;

        $scope.availableGroup = function(obj) {
            if (!obj) return false;
            if (!obj.scope_id && !obj.chapter_id && !obj.job_group_id && !obj.job_cluster_id) return $scope.groups;
            let classify = groupClassify;
            if (obj.scope_id) {
                classify = classify.filter(val => val.scope_id == obj.scope_id);
            }
            if (obj.chapter_id) {
                classify = classify.filter(val => val.chapter_id == obj.chapter_id);
            }
            if (obj.job_group_id) {
                classify = classify.filter(val => val.job_group_id == obj.job_group_id);
            }
            if (obj.job_cluster_id) {
                classify = classify.filter(val => val.job_cluster_id == obj.job_cluster_id);
            }
            let group_ids = classify.map(val => val.group_id);
            return $scope.groups.filter(val => arrayInclude(group_ids, val.id));
        }

        var searchProductTable1;
        var searchProductTable2;

        $('#search-product-table2 tbody').on('click', 'tr', function () {
            var product = searchProductTable2.row($(this)).data();
            if (!product) return;
            $scope.addProductReplacements(product);
        });

        $scope.resetSearchProduct = function() {
            $scope.search = {
                name: "",
                code: "",
                model: "",
                product_type: "",
                product_cate: "",
                brand_id: "",
                group_id: "",
                product_types: [],
                product_cates: [],
                brand_ids: [],
                group_ids: [],
                origin_id: "",
                scope_id: "",
                chapter_id: "",
                job_group_id: "",
                job_cluster_id: "",
                barcode: ""
            };
            setTimeout(() => {
                $('.select2-in-modal').trigger('change');
                $('.select2-model-in-modal').val('').trigger('change');
            })
            $scope.submitSearch();
        }


        $scope.chooseProduct = function(type) {
            if(type == 1) {
                $("#searchProduct1").modal('show');
            } else {
                $("#searchProduct2").modal('show');
            }
            $scope.resetSearchProduct();
        };

        $scope.chooseProducts = function () {
            $scope.product_ids  = [];

            var rows_selected = searchProductTable1.column(0).checkboxes.selected();

            $.each(rows_selected, function (index, rowId) {
                sendRequest({
                    type: 'GET',
                    url: `/admin/products/${rowId}/getData`,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.addProducts(response.data);
                        }
                    }
                }, $scope);

                $scope.product_ids.push(rowId);
            });

            if(! $scope.product_ids.length) {
                toastr.warning('Chưa chọn hàng hoá');

                return;
            }

            toastr.success('Thêm thành công');

            $("#searchProduct1").modal('hide');
        }

        $scope.chooseProductReplacements = function () {
            $scope.product_replacement_ids  = [];

            var rows_selected = searchProductTable2.column(0).checkboxes.selected();

            $.each(rows_selected, function (index, rowId) {
                sendRequest({
                    type: 'GET',
                    url: `/admin/products/${rowId}/getData`,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.addProductReplacements(response.data);
                        }
                    }
                }, $scope);

                $scope.product_replacement_ids.push(rowId);
            });

            if(! $scope.product_replacement_ids.length) {
                toastr.warning('Chưa chọn vật tư');

                return;
            }

            toastr.success('Thêm thành công');

            $("#searchProduct2").modal('hide');
        }

        $scope.submitSearch = function() {
            if (!searchProductTable1) {
                searchProductTable1 = $('#search-product-table1').DataTable({
                    processing: true,
                    serverSide: true,
                    order: [],
                    ajax: {
                        url: '{!! route('searchProduct') !!}',
                        data: function (d) {
                            d.for_update_list_products = true;
                            d.name = $scope.search.name;
                            d.is_service_quotation = $scope.search.is_service_quotation;
                            d.code = $scope.search.code;
                            d.model = $scope.search.model;
                            d.product_type = $scope.search.product_type;
                            d.product_types = $scope.search.product_types;
                            d.brand_id = $scope.search.brand_id;
                            d.brand_ids = $scope.search.brand_ids;
                            d.group_id = $scope.search.group_id;
                            d.group_ids = $scope.search.group_ids;
                            d.origin_id = $scope.search.origin_id;
                            d.manufacture_id = $scope.search.manufacture_id;
                            d.product_cate = $scope.search.product_cate;
                            d.product_cates = $scope.search.product_cates;
                            d.scope_id = $scope.search.scope_id;
                            d.chapter_id = $scope.search.chapter_id;
                            d.job_group_id = $scope.search.job_group_id;
                            d.job_cluster_id = $scope.search.job_cluster_id;
                            d.group_id_use = $scope.search.group_id_use;
                            d.product_id_use = $scope.search.product_id_use;
                            d.vehicle_manufact_id = $scope.search.vehicle_manufact_id;
                            d.vehicle_brand_id = $scope.search.vehicle_brand_id;
                            d.vehicle_model_id = $scope.search.vehicle_model_id;
                            d.vehicle_life_id = $scope.search.vehicle_life_id;
                            d.check_in_stock = $scope.search.check_in_stock;
                        }
                    },
                    columnDefs: [
                        {
                            'targets': 0,
                            'checkboxes': {
                                'selectAllPages': true
                            }
                        }
                    ],
                    select: {
                        'style': 'multi'
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'id', orderable: false},
                        {data: 'DT_RowIndex', orderable: false, className: "text-center", title: "STT"},
                        {data: 'avatar', orderable: false, className: "text-center product-fancy", title: "Ảnh"},
                        {data: 'name', className: "product-name", orderable: false, title: "Tên hàng hóa"},
                        {data: 'model_name', title: "Model"},
                        {data: 'code', orderable: false, title: "Mã"},
                        {data: 'product_type', orderable: false, title: "Tính chất hàng hóa"},
                        {data: 'in_stock', orderable: false, title: "Tồn"},
                        {
                            data: 'note',
                            title: "Lưu ý",
                            orderable: false,
                            render: function(data) {
                                return `<span class="text-danger">${data || ''}</span>`;
                            }
                        },
                    ],
                });
            } else {
            searchProductTable1.draw();
            }

            if (!searchProductTable2) {
                searchProductTable2 = $('#search-product-table2').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    order: [],
                    ajax: {
                        url: "{!! route('searchProduct') !!}",
                        data: function (d) {
                            d.name = $scope.search.name;
                            d.code = $scope.search.code;
                            d.model = $scope.search.model;
                            d.product_type = $scope.search.product_type;
                            d.product_types = $scope.search.product_types;
                            d.brand_id = $scope.search.brand_id;
                            d.brand_ids = $scope.search.brand_ids;
                            d.group_id = $scope.search.group_id;
                            d.group_ids = $scope.search.group_ids;
                            d.origin_id = $scope.search.origin_id;
                            d.manufacture_id = $scope.search.manufacture_id;
                            d.product_cate = $scope.search.product_cate;
                            d.product_cates = $scope.search.product_cates;
                            d.scope_id = $scope.search.scope_id;
                            d.chapter_id = $scope.search.chapter_id;
                            d.job_group_id = $scope.search.job_group_id;
                            d.job_cluster_id = $scope.search.job_cluster_id;
                            d.barcode = $scope.search.barcode;
                            d.is_service_quotation = true;
                        }
                    },
                    columnDefs: [
                        {
                            'targets': 0,
                            'checkboxes': {
                                'selectAllPages': true
                            }
                        }
                    ],
                    select: {
                        'style': 'multi'
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'id', orderable: false},
                        {data: 'name', className: "product-name"},
                        {
                            data: 'manufacture',
                            orderable: false,
                            render: function(data) {
                                return data.name;
                            }
                        },
                        {
                            data: 'model',
                            orderable: false,
                            render: function(data) {
                                return data.name;
                            }
                        },
                        {data: 'code'},
                        {
                            data: 'all_barcodes',
                            orderable: false,
                        },
                        {
                            data: 'group',
                            orderable: false,
                            render: function(data) {
                                return data.name;
                            }
                        },
                        {data: 'note'},
                        {
                            data: 'product_cate',
                            orderable: false,
                        },
                    ],
                });
            } else {
                searchProductTable2.draw();
            }
        };

        $scope.addProductReplacements = function (product) {
            let exist = $scope.form.productReplacements.find(val => val.product_id == product.id);
            if (exist) {
                toastr.warning('Vật tư thay thế đã được chọn!');
                return false;
            };
            sendRequest({
                type: 'GET',
                url: `/admin/products/${product.id}/getData`,
                success: function(response) {
                    if (response.success) {
                        $scope.form.addProductReplacements(response.data);
                        console.log(response.data);
                        toastr.success('Thêm thành công');
                    }
                }
            }, $scope);
        }

        $scope.tabs = {
            'dich_vu_sua_chua': getProductReplacementsValid,
            'vat_tu_thay_the': getCostValidate,
            'thiet_bi': getProducts
        }

        function getCostValidate() {
            return ['costs'];
        }

        function getProductReplacementsValid() {
            return ['productReplacements'];
        }

        function getProducts() {
            return ['products'];
        }

        $scope.tabHasError = function(tab) {
            if (!$scope.tabs[tab] || !$scope.errors) return false;
            for (let key in $scope.errors) {
                if ($scope.tabs[tab]().includes(key)) return true;
            }
            return false;
        }

        // chọn product

        // $scope.$watch('form.type', function () {
        //     if($scope.form.type == 2) {
        //         $scope.form.name = 'Chưa xác định rõ nguyên nhân';
        //     }
        //     if ($scope.form.type == 1) {
        //         if ($scope.form.name == 'Chưa xác định rõ nguyên nhân') {
        //             $scope.form.name = '';
        //         }
        //     }

        //     $scope.$applyAsync();
        // })

        // 17/09

        $scope.submit = function (status) {
            $scope.loading = true;
            let data = $scope.form.submit_data;
            $.ajax({
                type: 'POST',
                url: "{{ route('deviceErrors.store') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                        Data.setDeviceError(response.data);
                        $scope.form = new DeviceError({}, {scope: $scope});
                        $("#createDeviceError").modal('hide');
                        $scope.loading = false;
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading = false;
                    }
                },
                error: function () {
                    $scope.loading = false;
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function () {
                    $scope.$applyAsync();
                }
            });
        }

        $scope.cancel = function() {
            $scope.form = new DeviceError({}, {scope: $scope});
        }

    })
</script>

