<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin hàng hóa</h4>
            </div>
            <div class="card-block">
                <div class="row form-row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại hàng hóa</label>
                            <select class="form-control select2"
                                    ng-model="product.product_type">
                                <option value="">Chọn loại hàng hóa</option>
                                <option ng-repeat="type in product_types" ng-value="type.value"
                                        ng-selected="product.product_type == type.value">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.product_type">
                                <strong><% errors.product_type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Model </label>
                            <div class="input-group mb-0">
                                <select ng-model="product.model_id"
                                        class="select2-model form-control" name="model_id">
                                    <option value="">Chọn model</option>
                                    @if (isset($product))
                                        <option value="{{ $product->model_id }}"
                                                selected>{{ $product->model->name }}</option>
                                    @endIf
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-white" type="button" data-toggle="modal"
                                            data-target="#createModel">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.model_id">
                                <strong><% errors.model_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại hàng hóa</label>
                            <select class="form-control select2"
                                    ng-model="product.product_cate">
                                <option value="">Chọn kiểu hàng hóa</option>
                                <option ng-repeat="cate in cates" ng-value="cate.id"
                                        ng-selected="product.product_cate == cate.id">
                                    <% cate.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.product_cate">
                                <strong><% errors.product_cate[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên hàng hóa</label>
                            <input class="form-control"
                                   ng-class="{'is-invalid': errors && errors.name}"
                                   type="text" ng-model="product.name"
                                   placeholder="VD: Súng phun sơn...">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên hàng thường gọi</label>
                            <input class="form-control"
                                   type="text" ng-model="product.common_name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tiếng Anh</label>
                            <input class="form-control"
                                   ng-class="{'is-invalid': errors && errors.english_name}"
                                   type="text" ng-model="product.english_name">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.english_name">
                                <strong><% errors.english_name[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" rows="3"
                                      ng-class="{'is-invalid': errors && errors.note}"
                                      ng-model="product.note"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.note">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Tài liệu kỹ thuật</h4>
            </div>
            <div class="card-block">
                <table class="table no-more-tables">
                    <thead>
                    <tr>
                        <th style="width: 50px">STT</th>
                        <th style="width: 350px">Danh mục</th>
                        <th>Tài liệu</th>
                        <th style="width: 80px" class="text-center v-align-middle">
                            <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="product.addTechAttachment()">
                                <i class="fa fa-plus"></i>
                            </button>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="a in product.tech_attachments track by $index">
                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                        <td class="v-align-middle">
                            <select ng-model="a.attachment_type_id"
                                    class="select2-dynamic form-control">
                                <option value="">Chọn danh mục</option>
                                <option ng-repeat="i in a.types" value="<% i.id %>"
                                        ng-selected="a.attachment_type_id == i.id"><% i.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['tech_attachments.' + $index + '.attachment_type_id'][0] %></strong>
                            </span>
                        </td>
                        <td>
                            <div class="form-group custom-group">
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in a.files">
                                        <a href="javascript:void(0)" class="remove"
                                           ng-click="a.deleteFile(d)">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% d.path %>" target="_blank"
                                           class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d.path %>" target="_blank"
                                           class="mt-1 text-ellipsis"
                                           title="<% d.name %>"><% d.name %></a>
                                    </div>
                                    <div class="document-item"
                                         ng-repeat="d in a.addition_attachments"
                                         title="<% d.name ? d.name : 'Chọn file' %>"
                                         ng-class="{'error': errors && errors['tech_attachments.' + $parent.$index + '.attachments.' + $index]}">
                                        <a href="javascript:void(0)" class="remove"
                                           ng-click="a.removeFile($index)"><i
                                                class="fa fa-times"></i></a>
                                        <label
                                            class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="document<% $parent.$parent.$index %>-<% $index %>"
                                            ng-if="!d.name"></label>
                                        <label
                                            class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="document<% $parent.$parent.$index %>-<% $index %>"
                                            ng-if="d.name"></label>
                                        <label
                                            class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                            for="document<% $parent.$index %>-<% $index %>"><% d.name ? d.name : 'Chọn file'
                                            %></label>
                                        <input class="d-none attachments"
                                               data-index="<% $parent.$index %>-<% $index %>"
                                               type="file"
                                               accept=".pdf,.jpg,.png,.jpeg,.docx"
                                               id="document<% $parent.$index %>-<% $index %>">
                                    </div>
                                    <div class="document-item">
                                        <a href="javascript:void(0)"
                                           class="fa fa-plus fa-2x text-secondary"
                                           ng-click="a.addFile()"></a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['tech_attachments.' + $index + '.attachments'][0] %></strong>
                                </span>
                            </div>
                        </td>
                        <td class="text-center v-align-middle">
                            <button class="btn btn-link text-danger p-0" type="button"
                                    ng-click="product.removeTechAttachment($index)">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>
                    </tr>
                    <tr ng-if="!product.tech_attachments.length">
                        <td colspan="4">Chưa có dữ liệu</td>
                    </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['tech_attachments'][0] %></strong>
                </span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Thông số cơ bản <span class="text-danger">(*)</span></h4>
                <div class="tools">
                    <a href="javascript:;" class="collapse"></a>
                </div>
            </div>
            <div class="card-block">
                {{-- Thông số Bắt buộc (thuộc tính sản phẩm) --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Trọng lượng(kg)</label>
                            <input class="form-control" ng-model="product.weight">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.weight[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Kích thước(cm)</label>
                            <input class="form-control" ng-model="product.size">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.size[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Nhóm hàng hóa</label>
                    <div class="input-group mb-0">
                        <select ng-model="product.group_id" ng-change="changeGroup()"
                                class="form-control" name="group_id" ng-select2
                                ng-class="{'is-invalid': errors && errors.group_id}">
                            <option value="">Chọn nhóm hàng hóa</option>
                            <option ng-repeat="g in groups track by $index" ng-value="g.id"
                                    ng-selected="product.group_id == g.id">
                                <% g.name || group_name %>
                            </option>
                        </select>
                        <span class="input-group-btn">
                            <button class="btn btn-white" type="button" data-toggle="modal"
                                    data-target="#createGroup">
                                <i class="fa fa-plus"></i>
                            </button>
                        </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.group_id">
                        <strong><% errors.group_id[0] %></strong>
                    </span>
                </div>
                <label class="form-label" ng-if="product.attributes.length > 0">Thông số cơ bản
                    <span
                        class="text-danger">(*)</span></label>
                <table class="table no-more-tables" ng-if="product.attributes.length > 0">
                    <thead>
                    <tr>
                        <th>Tên</th>
                        <th>Giá trị</th>
                        <th>Đơn vị</th>
                        <th>Lưu</th>
                        <th>In</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="attr in product.attributes track by $index">
                        <td>
                            <% attr.attribute.name || attr.name %>
                        </td>
                        <td>
                            <input class="form-control" type="text"
                                   ng-model="attr.value"
                                   ng-class="{'is-invalid': errors && errors['attribute.' + $index + '.value']}">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['attribute.' + $index + '.value']">
                                <strong><% errors['attribute.' + $index + '.value'][0] %></strong>
                            </span>
                        </td>
                        <td>
                            <select ng-model="attr.unittech_id"
                                    class="select2-dynamic form-control">
                                <option value="">Chọn đơn vị</option>
                                <option ng-repeat="i in unittechs" ng-value="i.id"
                                        ng-selected="attr.unittech_id == i.id"><% i.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['attribute.' + $index + '.unittech_id']">
                                <strong><% errors['attribute.' + $index + '.unittech_id'][0] %></strong>
                            </span>
                        </td>
                        <td class="v-align-middle">
                            <div class="border-checkbox-section">
                                <div
                                    class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="attribute<% $index %>" ng-model="attr.require">
                                    <label class="border-checkbox-label m-0"
                                           for="attribute<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle">
                            <div class="border-checkbox-section" ng-if="attr.require">
                                <div
                                    class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="need_print<% $index %>"
                                           ng-model="attr.need_print">
                                    <label class="border-checkbox-label m-0"
                                           for="need_print<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="product.product_type === 'accessories'">
            <div class="card-header">
                <h4>Phụ tùng – Phụ kiện</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">Nhóm máy</label>
                    <div class="input-group mb-0">
                        <select ng-model="product.group_ids_use" multiple ng-select2
                                class="form-control"
                        >
                            <option value="">Chọn nhóm máy</option>
                            <option ng-repeat="g in groups track by $index" ng-value="g.id"
                                    ng-selected="arrayInclude(product.group_ids_use, g.id)">
                                <% g.name %>
                            </option>
                        </select>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.group_ids_use">
                        <strong><% errors.group_ids_use[0] %></strong>
                    </span>
                </div>

                <div class="form-group custom-group" ng-if="product.group_ids_use.length">
                    <label class="form-label required-label">Máy</label>

                    <div class="table-responsive">
                        <table
                            class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã máy</th>
                                <th>Tên máy</th>
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="searchProductUse()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="p in product.products_use">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% p.code || p.product.code %></td>
                                <td style="width: 350px; max-width: 350px">
                                    <% p.product_name || p.product.name %>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="product.removeProductsUse($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!product.products_use || !product.products_use.length">
                                <td colspan="4">
                                    Không có máy
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.product_ids_use">
                        <strong><% errors.product_ids_use[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card" ng-show="product.product_type === 'automotive_parts'">
            <div class="card-header">
                <h4>Phụ tùng ô tô</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Hãng xe</label>
                            <select class="select2 form-control"
                                    ng-model="product.vehicle_manufact_ids" multiple
                                    ng-change="changeVehicleManufact()"
                                    ng-class="{'is-invalid': errors && errors.vehicle_manufact_ids}"
                                    id="select-vehicle-manus">
                                <option ng-repeat="v in vehicleManufacts" ng-value="v.id"
                                        ng-selected="arrayInclude(product.vehicle_manufact_ids, v.id)">
                                    <% v.name %>
                                </option>
                            </select>
                            <div class="border-checkbox-section">
                                <div
                                    class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="choose_all_manufact"
                                           ng-model="product.choose_all_manufact"
                                           ng-change="changeManu(product)">
                                    <label class="border-checkbox-label m-0"
                                           for="choose_all_manufact">Chọn tất cả</label>
                                </div>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.vehicle_manufact_ids">
                        <strong><% errors.vehicle_manufact_ids[0] %></strong>
                    </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="">Loại xe</label>
                            {{--                            <div class="input-group mb-0">--}}
                            <select class="select2 form-control"
                                    ng-model="product.vehicle_brand_ids" multiple
                                    ng-change="changeVehicleBrand()"
                                    id="select-vehicle-brands">
                                <option ng-repeat="ve in vehicleBrandsAvaiable" ng-value="ve.id"
                                        ng-selected="arrayInclude(product.vehicle_brand_ids, ve.id)">
                                    <% ve.name %>
                                </option>
                            </select>
                            {{--                            </div>--}}

                            <div class="border-checkbox-section">
                                <div
                                    class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="choose_all_brand"
                                           ng-model="product.choose_all_brand"
                                           ng-change="changeBrand()">
                                    <label class="border-checkbox-label m-0"
                                           for="choose_all_brand">Chọn tất cả</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.vehicle_brand_ids">
                        <strong><% errors.vehicle_brand_ids[0] %></strong>
                    </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">

                            <label class="form-label ">Model xe</label>

                            <div class="input-group mb-0">
                                <select ng-model="product.vehicle_model_ids" multiple
                                        class="select2 form-control"
                                        ng-class="{'is-invalid': errors && errors.vehicle_model_ids}"
                                        id="select-vehicle-models"
                                        ng-change="changeVehicleModel()">
                                    <option ng-repeat="v in vehicleModelsAvaiable"
                                            ng-value="v.id"
                                            ng-selected="arrayInclude(product.vehicle_model_ids, v.id)">
                                        <% v.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="border-checkbox-section">
                                <div
                                    class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox"
                                           id="choose_all_model"
                                           ng-model="product.choose_all_model"
                                           ng-change="changeModel()">
                                    <label class="border-checkbox-label m-0"
                                           for="choose_all_model">Chọn tất cả</label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.vehicle_model_ids">
                        <strong><% errors.vehicle_model_ids[0] %></strong>
                    </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox"
                                       id="choose_all_life"
                                       ng-model="product.choose_all_life"
                                       ng-change="chooseAllLife()">
                                <label class="border-checkbox-label m-0" for="choose_all_life">Áp
                                    dụng tất cả đời xe cho model</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered" id="table">
                            <thead>
                            <tr>
                                <th>Hãng xe</th>
                                <th>Loại xe</th>
                                <th>Model xe</th>
                                <th>Đời xe</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr ng-repeat="model in product.vehicle_models">
                                <td rowspan="getRowSpanManu(model.manufact.id)">
                                    <% (model.manufact.name) %>
                                </td>
                                <td>
                                    <% (model.brand.name) %>
                                </td>
                                <td>
                                    <% (model.name) %>
                                </td>
                                <td>

                                    <div class="form-group custom-group">
                                        <div class="input-group mb-0">
                                            <select ng-model="model.vehicle_life_ids" multiple
                                                    ng-select2
                                                    class="form-control"
                                                    ng-class="{'is-invalid': errors && errors.vehicle_life_ids}"
                                                    id="select-vehicle-life<% model.id %>">
                                                <option ng-repeat="v in vehicleLifes"
                                                        ng-value="v.id"
                                                        ng-selected="arrayInclude(model.vehicle_life_ids, v.id)">
                                                    <% v.name %>
                                                </option>
                                            </select>
                                        </div>

                                        <div class="border-checkbox-section">
                                            <div
                                                class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox"
                                                       id="choose_all_life<% model.id %>"
                                                       ng-model="model.choose_all_life"
                                                       ng-change="changeLife(model, model.choose_all_life)">
                                                <label class="border-checkbox-label m-0"
                                                       for="choose_all_life<% model.id %>">Chọn
                                                    tất cả</label>
                                            </div>
                                        </div>
                                    </div>


                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="!hideDiv('accessories')">
            <div class="card-header">
                <h4>Phụ kiện tùy chọn mua thêm</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table
                        class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã phụ kiện</th>
                            <th>Tên phụ kiện</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="showModalSearchProduct('addAccessory')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="p in product.accessories">
                            <td><% $index + 1 %></td>
                            <td><% p.code || p.product.code %></td>
                            <td style="width: 350px; max-width: 350px">
                                <% p.product_name || p.product.name %>
                            </td>
                            <td><% p.order_code.name || p.product.order_code.name %></td>
                            <td ng-if="!p.units"><% p.unit_name %></td>
                            <td ng-if="p.units">
                                <select class="form-control select2-dynamic"
                                        ng-model="p.unit_id">
                                    <option ng-repeat="u in p.units" value="<% u.unit_id %>"
                                            ng-selected="u.unit_id == p.unit_id">
                                        <% u.name %>
                                        <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : ''
                                        %>
                                    </option>
                                </select>
                            </td>
                            <td>
                                <input class="form-control" type="number" min="0"
                                       ng-model="p.qty">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['accessories.' + $index + '.qty']">
                                        <strong><% errors['accessories.' + $index + '.qty'][0] %></strong>
                                    </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="product.removeAccessory($index)">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!product.accessories || !product.accessories.length">
                            <td colspan="7">
                                Không có phụ kiện
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                      ng-if="errors && errors['accessories']">
                    <strong><% errors['accessories'][0] %></strong>
                </span>
            </div>
        </div>

        <div class="card" ng-if="!hideDiv('repair_accessories')">
            <div class="card-header">
                <h4>Vật tư phục vụ sửa chữa - bảo dưỡng</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table
                        class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã vật tư</th>
                            <th>Tên vật tư</th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="showModalSearchProduct('addRepairAccessory')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="p in product.repair_accessories">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% p.code || p.product.code %></td>
                            <td style="width: 350px; max-width: 350px">
                                <% p.product_name || p.product.name %>
                            </td>
                            <td class="text-center v-align-middle">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="product.removeRepairAccessory($index)">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!product.repair_accessories || !product.repair_accessories.length">
                            <td colspan="4">
                                Không có vật tư
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['repair_accessories'][0] %></strong>
                </span>
            </div>
        </div>

        <div class="card" ng-if="!hideDiv('install_accessories')">
            <div class="card-header">
                <h4>Vật tư phục vụ lắp đặt</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table
                        class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã phụ kiện</th>
                            <th>Tên phụ kiện</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="showModalSearchProduct('addInstallAccessory')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="p in product.install_accessories">
                            <td><% $index + 1 %></td>
                            <td><% p.code || p.product.code %></td>
                            <td style="width: 350px; max-width: 350px">
                                <% p.product_name || p.product.name %>
                            </td>
                            <td><% p.order_code.name || p.product.order_code.name %></td>
                            <td ng-if="!p.units"><% p.unit_name %></td>
                            <td ng-if="p.units">
                                <select class="form-control select2-dynamic"
                                        ng-model="p.unit_id">
                                    <option ng-repeat="u in p.units" value="<% u.unit_id %>"
                                            ng-selected="u.unit_id == p.unit_id">
                                        <% u.name %>
                                        <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : ''
                                        %>
                                    </option>
                                </select>
                            </td>
                            <td>
                                <input class="form-control" type="number" min="0"
                                       ng-model="p.qty">
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['install_accessories.' + $index + '.qty'][0] %></strong>
                                    </span>
                            </td>
                            <td class="text-center v-align-middle">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="product.removeInstallAccessory($index)">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!product.install_accessories || !product.install_accessories.length">
                            <td colspan="7">
                                Không có phụ kiện
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                      ng-if="errors && errors['install_accessories']">
                    <strong><% errors['install_accessories'][0] %></strong>
                </span>
            </div>
        </div>

        <div class="card" ng-if="!hideDiv('recipe_products')">
            <div class="card-header">
                <h4>Công thức lắp ráp</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table
                        class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã nguyên vật liệu</th>
                            <th>Tên nguyên vật liệu</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>
                            <th>Bảo hành</th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="showModalSearchProduct('addRecipe')"
                                        ng-disabled="!product.can_update_recipe">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="p in product.recipe_products">
                            <td><% $index + 1 %></td>
                            <td><% p.code || p.product.code %></td>
                            <td style="width: 350px; max-width: 350px">
                                <% p.product_name || p.product.name %>
                            </td>
                            <td><% p.order_code || p.product.order_code.name %></td>
                            <td><% p.unit_name %></td>
                            <td>
                                <input class="form-control" type="number" min="0"
                                       ng-model="p.qty"
                                       ng-disabled="!product.can_update_recipe">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['recipe_products.' + $index + '.qty']">
                                        <strong><% errors['recipe_products.' + $index + '.qty'][0] %></strong>
                                    </span>
                            </td>
                            <td><% p.guarantee_data %></td>
                            <td class="text-center v-align-middle">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="product.removeRecipe($index)"
                                        ng-disabled="!product.can_update_recipe">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!product.recipe_products || !product.recipe_products.length">
                            <td colspan="7">
                                Chưa có công thức
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                      ng-if="errors && errors['recipe_products']">
                    <strong><% errors['recipe_products'][0] %></strong>
                </span>
            </div>
        </div>

        <div class="card" ng-if="!hideDiv('standard_accessories')">
            <div class="card-header">
                <h4>Phụ kiện tiêu chuẩn</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <textarea class="text-editor form-control" rows="5"
                              ng-model="product.standard_accessories" ck-editor height="200">
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.standard_accessories">
                        <strong><% errors.standard_accessories[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Đặc điểm</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                                            <textarea id="thongsokythuat" class="text-editor form-control" rows="5" height="200"
                                                      ng-model="product.product_attributes" ck-editor>
                                            </textarea>

                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.product_attributes">
                                                <strong><% errors.product_attributes[0] %></strong>
                                            </span>
                </div>
            </div>
        </div>

        <div class="card" ng-if="product.can_show_price">
            <div class="card-header">
                <h4>Giá theo đơn vị</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item" ng-repeat="u in product.units">
                        <a class="nav-link h-100 d-flex align-items-center" data-toggle="tab"
                           ng-click="product.unit = $index"
                           href="#units<% $index %>" role="tab"
                           ng-class="{'active': product.unit == $index}">
                            <span ng-if="!u.is_base"><% u.unit_name %></span>
                            <b ng-if="u.is_base" title="Đơn vị cơ bản"><% u.unit_name %></b>
                            <button class="btn btn-link text-danger"
                                    ng-click="product.removeUnit($index)" ng-if="u.can_delete">
                                <i class="fa fa-times"></i>
                            </button>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)">
                            <button class="btn btn-link text-info" ng-click="product.addUnit()">
                                <i class="fa fa-plus"></i>
                            </button>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0" ng-repeat="u in product.units"
                         id="units<% $index %>" ng-class="{'active': product.unit == $index}">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label" ng-if="!u.is_base">Đơn
                                        vị </label>
                                    <label class="form-label required-label" ng-if="u.is_base">Đơn
                                        vị cơ bản</label>
                                    <select ng-model="u.unit_id"
                                            class="select2-dynamic form-control"
                                            ng-disabled="!u.can_edit">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="unit in u.availableUnits()"
                                                ng-value="unit.id"
                                                ng-selected="u.unit_id == unit.id"><% unit.name
                                            %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['units.' + $index + '.unit_id']">
                                        <strong><% errors['units.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Hệ số quy
                                        đổi </label>
                                    <input class="form-control" type="number" step=".1"
                                           ng-model="u._unit_coefficient" ng-if="!u.is_base"
                                          >
                                    <input class="form-control" type="text" ng-value="1"
                                           ng-if="u.is_base" disabled>
                                    <div ng-repeat="o in u.other_units" class="text-info">
                                        <small><i>1 <% u.unit_name %> =
                                                <% u.unit_coefficient / o.unit_coefficient %>
                                                <% o.unit_name %></i></small>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['units.' + $index + '.unit_coefficient']">
                                        <strong><% errors['units.' + $index + '.unit_coefficient'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Nguồn gốc</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label required-label">Thương hiệu </label>
                    <div class="input-group mb-0">
                        <select ng-model="product.brand_id" name="brand_id"
                                class="select2 form-control"
                                ng-class="{'is-invalid': errors && errors.brand_id}">
                            <option value="">Chọn thương hiệu</option>
                            <option ng-repeat="b in brands" ng-value="b.id" ng-selected="b.id == product.brand_id">
                                <% b.name %>
                            </option>
{{--                            @foreach ($brands as $brand)--}}
{{--                                <option value="{{$brand->id}}"--}}
{{--                                        ng-selected="product.brand_id == {{$brand->id}}">{{$brand->name}}</option>--}}
{{--                            @endforeach--}}
                        </select>
                        <span class="input-group-btn">
                        <button class="btn btn-white" type="button" data-toggle="modal"
                                data-target="#createBrand">
                            <i class="fa fa-plus"></i>
                        </button>
                    </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.brand_id">
                        <strong><% errors.brand_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Xuất xứ </label>
                    <div class="input-group mb-0">
                        <select ng-model="product.origin_id" name="origin_id"
                                class="select2 form-control"
                                ng-class="{'is-invalid': errors && errors.origin_id}">
                            <option value="">Chọn xuất xứ</option>
                            <option ng-repeat="o in origins" ng-value="o.id" ng-selected="o.id == product.origin_id">
                                <% o.name %>
                            </option>
{{--                            @foreach ($origins as $origin)--}}
{{--                                <option value="{{$origin->id}}"--}}
{{--                                        ng-selected="product.origin_id == {{$origin->id}}">{{$origin->name}}</option>--}}
{{--                            @endforeach--}}
                        </select>
                        <span class="input-group-btn">
                        <button class="btn btn-white" type="button" data-toggle="modal"
                                data-target="#createOrigin">
                            <i class="fa fa-plus"></i>
                        </button>
                    </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.origin_id">
                        <strong><% errors.origin_id[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Hãng sản xuất </label>
                    <div class="input-group mb-0">
                        <select ng-model="product.manufacture_id" name="manufacture_id"
                                ng-change="changeManufacture(product)"
                                class="select2 form-control"
                                ng-class="{'is-invalid': errors && errors.manufacture_id}">
                            <option value="">Chọn hãng sản xuất</option>
                            <option ng-repeat="m in manufactures" ng-value="m.id" ng-selected="m.id == product.manufacture_id">
                                <% m.name %>
                            </option>
{{--                            @foreach ($manufactures as $manufacture)--}}
{{--                                <option value="{{$manufacture->id}}"--}}
{{--                                        ng-selected="product.manufacture_id == {{$manufacture->id}}">{{$manufacture->name}}</option>--}}
{{--                            @endforeach--}}
                        </select>
                        <span class="input-group-btn">
                            <button class="btn btn-white" type="button" data-toggle="modal"
                                    data-target="#createManufacture">
                                <i class="fa fa-plus"></i>
                            </button>
                        </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.manufacture_id">
                        <strong><% errors.manufacture_id[0] %></strong>
                    </span>
                </div>


                <div class="form-group custom-group">
                    <label class="form-label">Nhà cung cấp</label>
                    <select class="form-control select2" ng-model="product.suppliers"
                            multiple="multiple">
                        <option ng-repeat="s in suppliers" ng-value="s.id"
                                ng-selected="arrayInclude(product.suppliers, s.id)">
                            <% s.short_name %>
                        </option>
                    </select>

                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors.suppliers">
                        <strong><% errors.suppliers[0] %></strong>
                    </span>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Công ty</label>
                    <select ng-model="product.company_id" class="select2 form-control">
                        <option value="" ng-selected="product.company_id == null">Chọn công ty
                        </option>
                        @foreach (\App\Model\Common\Company::getForSelect() as $c)
                            <option value="{{$c->id}}"
                                    ng-selected="product.company_id == {{$c->id}}">{{$c->name}}</option>
                        @endforeach
                    </select>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.company_id[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Ảnh hàng hóa</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs md-tabs" role="tablist">
                    <li class="nav-item text-center" style="width: calc(100% / 2)">
                        <a class="nav-link active" data-toggle="tab" href="#tab1AnhDaiDien"
                           role="tab">Ảnh
                            đại diện <span class="text-danger">(*)</span></a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item text-center" style="width: calc(100% / 2)">
                        <a class="nav-link" data-toggle="tab" href="#tab1AnhMoTa" role="tab">Ảnh
                            mô tả</a>
                        <div class="slide"></div>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="tab1AnhDaiDien">
                        <div class="product-avatar">
                            <input class="form-control"
                                   ng-class="{'is-invalid': errors && errors.avatar}"
                                   type="file" id="upload-avatar" accept="image/*">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.avatar">
                                <strong><% errors.avatar[0] %></strong>
                            </span>
                            <img ng-if="product.avatar" ng-src="<% product.avatar %>"
                                 class="mt-2 w-100">
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab1AnhMoTa">
                        <div class="dropzone" id="galleries">
                            <div class="dz-message" data-dz-message>
                                <span>Chọn ảnh để upload</span></div>
                        </div>
                        <div
                            class="mt-2 product-galleries d-flex flex-wrap justify-content-center"
                            ng-if="product.galleries && product.galleries.length"
                            ui-sortable ng-model="product.galleries">
                            <div class="position-relative m-1 product-gallery"
                                 ng-repeat="img in product.galleries">
                                <img ng-src="<% img %>" width="100" height="100">
                                <button type="button"
                                        class="btn btn-link fa fa-times text-danger delete-img"
                                        ng-click="deleteImg(img)"></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Video</h4>
            </div>
            <div class="card-block">
                {{-- Video Hàng hóa --}}
                <table class="table no-more-tables">
                    <thead>
                    <tr>
                        <th>Tên</th>
                        <th>URL</th>
                        <th ng-click="product.addVideo()"><i class="fa fa-plus"
                                                             aria-hidden="true"></i></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="video in product.videos">
                        <td>
                            <input class="form-control" type="text" ng-model="video.name"
                                   ng-class="{'is-invalid': errors && errors['videos.' + $index + '.name']}">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['videos.' + $index + '.name']">
                                <strong><% errors['videos.' + $index + '.name'][0] %></strong>
                            </span>
                        </td>
                        <td>
                            <input class="form-control" type="text" ng-model="video.url"
                                   ng-class="{'is-invalid': errors && errors['videos.' + $index + '.url']}">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['videos.' + $index + '.url']">
                                <strong><% errors['videos.' + $index + '.url'][0] %></strong>
                            </span>
                        </td>
                        <td ng-click="product.removeVideo($index)">
                            <i class="fa fa-minus" aria-hidden="true"></i>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
