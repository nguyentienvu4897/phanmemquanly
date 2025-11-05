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
                            <label class="form-label required-label">Tính chất hàng hóa</label>
                            <select class="form-control select2" ng-model="product.product_type" disabled>
                                <option value="">Chọn loại hàng hóa</option>
                                <option ng-repeat="type in product_types" ng-value="type.value" ng-selected="product.product_type == type.value">
                                    <% type.name %>
                                </option>
                            </select>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Model </label>
                            <div class="input-group mb-0">
                                <select ng-model="product.model_id" class="select2-model form-control" name="model_id" disabled>
                                    <option value="">Chọn model</option>
                                    @if (isset($product))
                                        <option value="{{ $product->model_id }}" selected>{{ $product->model->name }}</option>
                                    @endIf
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại hàng hóa</label>
                            <select class="form-control select2" ng-model="product.product_cate" disabled>
                                <option value="">Chọn kiểu hàng hóa</option>
                                <option ng-repeat="cate in cates" ng-value="cate.id" ng-selected="product.product_cate == cate.id"><% cate.name %></option>
                            </select>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên hàng hóa</label>
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                                type="text" ng-model="product.name" placeholder="VD: Súng phun sơn...">

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên hàng thường gọi</label>
                            <input class="form-control"
                                type="text" ng-model="product.common_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tiếng Anh</label>
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.english_name}"
                                type="text" ng-model="product.english_name" disabled>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Barcode</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.barcode}"
                                           type="text" ng-model="product.barcode" disabled>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Định mức công lắp đặt</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.norm}"
                                           ng-model="product.norm" type="number" step="0.001" disabled>

                                </div>
                            </div>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Bảo hành</label>
                            <div class="input-group">
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.guarantee}"
                                       ng-model="product.guarantee" type="number" style="width: 70%" disabled>
                                <select ng-model="product.guarantee_type" class="select2 form-control" disabled
                                        ng-class="{'is-invalid': errors && errors.guarantee_type}">
                                    <option></option>
                                    <option value="ngay" ng-selected="product.guarantee_type == 'ngay'">Ngày</option>
                                    <option value="thang" ng-selected="product.guarantee_type == 'thang'">Tháng</option>
                                    <option value="nam" ng-selected="product.guarantee_type == 'nam'">Năm</option>
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" rows="3"
                                      ng-class="{'is-invalid': errors && errors.note}"
                                      ng-model="product.note" disabled></textarea>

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
{{--                        <th style="width: 80px" class="text-center v-align-middle">--}}
{{--                            <button class="btn btn-link text-success p-0" type="button"--}}
{{--                                ng-click="product.addTechAttachment()">--}}
{{--                                <i class="fa fa-plus"></i>--}}
{{--                            </button>--}}
{{--                        </th>--}}
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="a in product.tech_attachments track by $index">
                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                        <td class="v-align-middle">
                            <select ng-model="a.attachment_type_id" class="select2-dynamic form-control" disabled>
                                <option value="">Chọn danh mục</option>
                                <option ng-repeat="i in a.types" value="<% i.id %>" ng-selected="a.attachment_type_id == i.id"><% i.name %></option>
                            </select>

                        </td>
                        <td>
                            <div class="form-group custom-group">
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in a.files">
                                        <a href="javascript:void(0)" class="remove" ng-click="a.deleteFile(d)">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
                                    </div>
                                    <div class="document-item" ng-repeat="d in a.addition_attachments"
                                        title="<% d.name ? d.name : 'Chọn file' %>"
                                        ng-class="{'error': errors && errors['tech_attachments.' + $parent.$index + '.attachments.' + $index]}" disabled>
                                        <a href="javascript:void(0)" class="remove" ng-click="a.removeFile($index)"><i
                                                class="fa fa-times"></i></a>
                                        <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="document<% $parent.$parent.$index %>-<% $index %>" ng-if="!d.name"></label>
                                        <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="document<% $parent.$parent.$index %>-<% $index %>" ng-if="d.name"></label>
                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                            for="document<% $parent.$index %>-<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                        <input class="d-none attachments" data-index="<% $parent.$index %>-<% $index %>" type="file"
                                            accept=".pdf,.jpg,.png,.jpeg,.docx" id="document<% $parent.$index %>-<% $index %>">
                                    </div>
                                    <div class="document-item">
                                        <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                            ng-click="a.addFile()"></a>
                                    </div>
                                </div>

                            </div>
                        </td>
{{--                        <td class="text-center v-align-middle">--}}
{{--                            <button class="btn btn-link text-danger p-0" type="button"--}}
{{--                                ng-click="product.removeTechAttachment($index)">--}}
{{--                                <i class="fa fa-minus"></i>--}}
{{--                            </button>--}}
{{--                        </td>--}}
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
                            <input class="form-control" ng-model="product.weight" disabled>

                        </div>
                    </div>
					<div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Kích thước(cm)</label>
                            <input class="form-control" ng-model="product.size" disabled>

                        </div>
                    </div>
				</div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Nhóm hàng hóa</label>
                    <div class="input-group mb-0">
                        <select ng-model="product.group_id" ng-change="changeGroup()"
                                class="form-control" name="group_id" ng-select2
                                ng-class="{'is-invalid': errors && errors.group_id}" disabled>
                            <option value="">Chọn nhóm hàng hóa</option>
                            <option ng-repeat="g in groups track by $index" ng-value="g.id" ng-selected="product.group_id == g.id">
                                <% g.name %>
                            </option>
                        </select>

                    </div>

                </div>
                <label class="form-label" ng-if="product.attributes.length > 0">Thông số cơ bản <span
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
                            <% attr.name %>
                        </td>
                        <td>
                            <input class="form-control" type="text"
                                    ng-model="attr.value" ng-class="{'is-invalid': errors && errors['attribute.' + $index + '.value']}" disabled>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attribute.' + $index + '.value']">
                                <strong><% errors['attribute.' + $index + '.value'][0] %></strong>
                            </span>
                        </td>
                        <td>
                            <select ng-model="attr.unittech_id"
                                    class="select2-dynamic form-control" disabled>
                                <option value="">Chọn đơn vị</option>
                                <option ng-repeat="i in unittechs" ng-value="i.id" ng-selected="attr.unittech_id == i.id"><% i.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attribute.' + $index + '.unittech_id']">
                                <strong><% errors['attribute.' + $index + '.unittech_id'][0] %></strong>
                            </span>
                        </td>
                        <td class="v-align-middle">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="attribute<% $index %>" ng-model="attr.require" disabled>
                                    <label class="border-checkbox-label m-0" for="attribute<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        <td class="v-align-middle">
                            <div class="border-checkbox-section" ng-if="attr.require">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="need_print<% $index %>" ng-model="attr.need_print" disabled>
                                    <label class="border-checkbox-label m-0" for="need_print<% $index %>"></label>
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
                            <option ng-repeat="g in groups track by $index" ng-value="g.id" ng-selected="arrayInclude(product.group_ids_use, g.id)">
                                <% g.name %>
                            </option>
                        </select>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.group_ids_use">
                        <strong><% errors.group_ids_use[0] %></strong>
                    </span>
                </div>

                <div class="form-group custom-group" ng-if="product.group_ids_use.length">
                    <label class="form-label required-label">Máy</label>

                    <div class="table-responsive">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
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

                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.product_ids_use">
                        <strong><% errors.product_ids_use[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="card" ng-if="product.product_type === 'automotive_parts'">
            <div class="card-header">
                <h4>Phụ tùng ô tô</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hãng xe</label>
                            <div class="input-group mb-0">
                                <select ng-model="product.vehicle_manufact_ids" multiple ng-select2
                                        class="form-control" ng-change="changeVehicleManufact()"
                                        ng-class="{'is-invalid': errors && errors.vehicle_manufact_ids}" disabled>
                                    <option value="">Chọn nhóm máy</option>
                                    <option ng-repeat="v in vehicleManufacts track by $index" ng-value="v.id" ng-selected="arrayInclude(product.vehicle_manufact_ids, v.id)">
                                        <% v.name %>
                                    </option>
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại xe</label>
                            <div class="input-group mb-0">
                                <select ng-model="product.vehicle_brand_ids" multiple ng-select2
                                        class="form-control" ng-change="changeVehicleBrand()"
                                        ng-class="{'is-invalid': errors && errors.vehicle_brand_ids}" disabled>
                                    <option value="">Chọn nhóm máy</option>
                                    <option ng-repeat="v in vehicleBrandsAvaiable track by $index" ng-value="v.id" ng-selected="arrayInclude(product.vehicle_brand_ids, v.id)">
                                        <% v.name %>
                                    </option>
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Model xe</label>
                            <div class="input-group mb-0">
                                <select ng-model="product.vehicle_model_ids" multiple ng-select2
                                        class="form-control"
                                        ng-class="{'is-invalid': errors && errors.vehicle_model_ids}" disabled>
                                    <option value="">Chọn nhóm máy</option>
                                    <option ng-repeat="v in vehicleModelsAvaiable track by $index" ng-value="v.id" ng-selected="arrayInclude(product.vehicle_model_ids, v.id)">
                                        <% v.name %>
                                    </option>
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đời xe</label>
                            <div class="input-group mb-0">
                                <select ng-model="product.vehicle_life_ids" multiple ng-select2
                                        class="form-control"
                                        ng-class="{'is-invalid': errors && errors.vehicle_life_ids}" disabled>
                                    <option value="">Chọn nhóm máy</option>
                                    <option ng-repeat="v in vehicleLifes track by $index" ng-value="v.id" ng-selected="arrayInclude(product.vehicle_life_ids, v.id)">
                                        <% v.name %>
                                    </option>
                                </select>
                            </div>

                        </div>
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
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã phụ kiện</th>
                            <th>Tên phụ kiện</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>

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
                                    <select class="form-control select2-dynamic" ng-model="p.unit_id">
                                        <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="u.unit_id == p.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input class="form-control" type="number" min="0" ng-model="p.qty">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['accessories.' + $index + '.qty']">
                                        <strong><% errors['accessories.' + $index + '.qty'][0] %></strong>
                                    </span>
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

            </div>
        </div>

		<div class="card" ng-if="!hideDiv('repair_accessories')">
            <div class="card-header">
                <h4>Vật tư phục vụ sửa chữa - bảo dưỡng</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã vật tư</th>
                            <th>Tên vật tư</th>

                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="p in product.repair_accessories">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% p.code || p.product.code %></td>
                                <td style="width: 350px; max-width: 350px">
                                    <% p.product_name || p.product.name %>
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

            </div>
        </div>

        <div class="card" ng-if="!hideDiv('install_accessories')">
            <div class="card-header">
                <h4>Vật tư phục vụ lắp đặt</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã phụ kiện</th>
                            <th>Tên phụ kiện</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>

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
                                    <select class="form-control select2-dynamic" ng-model="p.unit_id">
                                        <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="u.unit_id == p.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input class="form-control" type="number" min="0" ng-model="p.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['install_accessories.' + $index + '.qty'][0] %></strong>
                                    </span>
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

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Công thức lắp ráp</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã nguyên vật liệu</th>
                            <th>Tên nguyên vật liệu</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>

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
                                    <input class="form-control" type="number" min="0" ng-model="p.qty" ng-disabled="!product.can_update_recipe" disabled>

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
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['recipe_products']">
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
                        ng-model="product.standard_accessories" ck-editor height="200" disabled>
                    </textarea>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Đặc điểm</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <textarea id="thongsokythuat" class="text-editor form-control" rows="10"
                        ng-model="product.product_attributes" ck-editor disabled>
                    </textarea>

                </div>
            </div>
        </div>
        @if(\Auth::user()->can('Quản lý giá'))
		<div class="card">
            <div class="card-header">
                <h4>Hệ số giá theo công ty</h4>
            </div>
            <div class="card-block">
				<div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Công ty</th>
                            <th>Hệ số</th>

                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="p in product.company_coefficients">
                                <td class="text-center"><% $index + 1 %></td>
                                <td>
									<select class="form-control select2-dynamic" ng-model="p.company_id" disabled>
										<option value="">Chọn công ty</option>
										<option ng-repeat="c in p.companies" value="<% c.id %>" ng-selected="c.id == p.company_id">
											<% c.name %>
										</option>
									</select>

								</td>
								<td>
									<input class="form-control" only-number decimal-upto-2="4" ng-model="p._coefficient" disabled>

								</td>

                            </tr>
                            <tr ng-if="!product.company_coefficients || !product.company_coefficients.length">
                                <td colspan="4">
                                    Không dữ liệu
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4>Khác</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">% giảm giá thanh lý </label>
                    <input type="text" ng-model="product.rate_liquidation"
                           class="form-control" id="rate_liquidation" disabled>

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
                        <a class="nav-link h-100 d-flex align-items-center" data-toggle="tab" ng-click="product.unit = $index"
                            href="#units<% $index %>" role="tab" ng-class="{'active': product.unit == $index}">
                            <span ng-if="!u.is_base"><% u.unit_name %></span>
                            <b ng-if="u.is_base" title="Đơn vị cơ bản"><% u.unit_name %></b>
                            <button class="btn btn-link text-danger" ng-click="product.removeUnit($index)" ng-if="u.can_delete">
                                <i class="fa fa-times"></i>
                            </button>
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)">
                            <button class="btn btn-link text-info" ng-click="product.addUnit()">
                                <i class="fa fa-plus" ></i>
                            </button>
                        </a>
                    </li> --}}
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0" ng-repeat="u in product.units" id="units<% $index %>" ng-class="{'active': product.unit == $index}">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label" ng-if="!u.is_base">Đơn vị </label>
                                    <label class="form-label required-label" ng-if="u.is_base">Đơn vị cơ bản</label>
                                    <select ng-model="u.unit_id" class="select2-dynamic form-control" ng-disabled="!u.can_edit" disabled>
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="unit in u.availableUnits()" ng-value="unit.id" ng-selected="u.unit_id == unit.id"><% unit.name %></option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Hệ số quy đổi </label>
                                    <input class="form-control" type="number" step=".1" ng-model="u._unit_coefficient" ng-if="!u.is_base" ng-disabled="!u.can_edit" disabled>
                                    <input class="form-control" type="text" ng-value="1" ng-if="u.is_base" disabled>
                                    <div ng-repeat="o in u.other_units" class="text-info">
                                        <small><i>1 <% u.unit_name %> = <% u.unit_coefficient / o.unit_coefficient %> <% o.unit_name %></i></small>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Giá vốn </label>
                                    <input class="form-control" type="text" ng-model="u.cost_price" disabled/>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Giá mua ngoài</label>
                                    <input class="form-control" type="text" ng-model="u.buy_price" disabled/>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Hệ số tính định mức hàng thúc đẩy bán</label>
                                    <input class="form-control" type="number" step="0.1" ng-model="u.sale_max_percent_coefficient" disabled/>

                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group custom-group">
                                    <label class="form-label">Định mức đàm phán giá hàng thúc đẩy bán(%)</label>
                                    <input class="form-control" type="number" ng-model="u.liquidation_sale_max_percent_coefficient" disabled />
                                </div>
                                <div class="border-checkbox-section" style="margin-top: 10px">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="according_base_price-<% $index %>"
                                               ng-model="u.according_base_price" disabled>
                                        <label class="border-checkbox-label m-0" for="according_base_price-<% $index %>">Tính theo giá niêm yết (=%Định mức đàm phán giá * hệ số )</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <table class="table no-more-tables">
                            <thead>
                                <tr>
                                    <th>Loại giá</th>
                                    <th>Hệ số</th>
                                    <th>Giá công thức</th>
                                    <th>Giá bán</th>
                                    <th>Định mức đàm phán giá (%)</th>
                                    <th>Ngày hiệu lực</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="price in u.prices track by $index">
                                    <td rowspan="<% price.rowspan %>">
                                        <% getNamePrice(price.price_type_id) %> <span class="text-danger">(*)</span>
                                    </td>
                                    <td>
                                        <input class="form-control" ng-model="price.coefficient" type="number" step=".1" disabled>
                                    </td>
                                    <td>
                                        <% price.recipe_price | number:0 %>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control" ng-model="price.price" type="text" disabled>
                                            <span class="input-group-addon">đ</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control" ng-model="price.sale_max_percent" type="text" disabled>
                                            <span class="input-group-addon">%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <b class="text-success">Đang áp dụng</b>
                                    </td>
                                </tr>
                                <tr ng-repeat="p in price.expected_prices">
                                    <td>
                                        <input class="form-control" ng-model="p.coefficient" type="number" step=".1" disabled>

                                    </td>
                                    <td>
                                        <% p.recipe_price | number %>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control" ng-model="p.price" type="text" disabled>
                                            <span class="input-group-addon">đ</span>
                                        </div>

                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control" ng-model="p.sale_max_percent" type="text" disabled>
                                            <span class="input-group-addon">%</span>
                                        </div>

                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <input class="form-control date" style="height:38px" ng-model="p.effect_date" type="text" disabled>
                                            <button class="btn btn-link ml-auto text-danger" ng-click="price.removeExpectedPrice($index)">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>

                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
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
                                class="select2 form-control" ng-class="{'is-invalid': errors && errors.brand_id}" disabled>
                            <option value="">Chọn thương hiệu</option>
                            @foreach ($brands as $brand)
                                <option value="{{$brand->id}}" ng-selected="product.brand_id == {{$brand->id}}">{{$brand->name}}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Xuất xứ </label>
                    <div class="input-group mb-0">
                        <select ng-model="product.origin_id" name="origin_id"
                                class="select2 form-control" ng-class="{'is-invalid': errors && errors.origin_id}" disabled>
                            <option value="">Chọn xuất xứ</option>
                            @foreach ($origins as $origin)
                                <option value="{{$origin->id}}" ng-selected="product.origin_id == {{$origin->id}}">{{$origin->name}}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Hãng sản xuất </label>
                    <div class="input-group mb-0">
                        <select ng-model="product.manufacture_id" name="manufacture_id" ng-change="changeManufacture(product)"
                                class="select2 form-control" ng-class="{'is-invalid': errors && errors.manufacture_id}" disabled>
                            <option value="">Chọn hãng sản xuất</option>
                            @foreach ($manufactures as $manufacture)
                                <option value="{{$manufacture->id}}" ng-selected="product.manufacture_id == {{$manufacture->id}}">{{$manufacture->name}}</option>
                            @endforeach
                        </select>

                    </div>

                </div>

                <div class="form-group custom-group">
                    <label class="form-label">Code đặt hàng</label>
                    <div class="input-group mb-0">
                        <select ng-model="product.barcode_id" class="select2 form-control" disabled>
                            <option value="" ng-selected="!product.barcode_id">Chọn code đặt hàng</option>
                            <option ng-repeat="s in availableBarcode(product)" ng-value="s.id" ng-selected="product.barcode_id == s.id"><% s.name %></option>
                        </select>

                    </div>

                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Nhà cung cấp</label>
                    <select class="form-control select2" ng-model="product.suppliers" multiple="multiple" disabled>
                        <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="arrayInclude(product.suppliers, s.id)"><% s.short_name %></option>
                    </select>


                </div>
                <div class="form-group custom-group">
                    <label class="form-label required-label">Công ty</label>
                    <select ng-model="product.company_id" class="select2 form-control" disabled>
                        <option value="" ng-selected="product.company_id == null">Chọn công ty</option>
                        @foreach (\App\Model\Common\Company::getForSelect() as $c)
                            <option value="{{$c->id}}" ng-selected="product.company_id == {{$c->id}}">{{$c->name}}</option>
                        @endforeach
                    </select>

                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Đặt hàng</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">Tên khai báo hải quan</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.customs_name}"
                        type="text" ng-model="product.customs_name" disabled>

                </div>
                <div class="form-group custom-group">
                <label class="form-label">HS Code</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.hs_code}"
                        type="text" ng-model="product.hs_code" disabled>

                </div>
                <div class="form-group custom-group">
                <label class="form-label">Thuế nhập khẩu (Không có CO)</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.import_tax}"
                    type="text" only-number decimal-upto-2="2" ng-model="product.import_tax" disabled>
                </div>
                <div class="form-group custom-group">
                <label class="form-label">Thuế nhập khẩu (Có CO)</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.import_tax_has_co}"
                    type="text" only-number decimal-upto-2="2" ng-model="product.import_tax_has_co" disabled>
                </div>
                <div class="form-group custom-group">
                    <label class="form-label">SL tối thiểu nhập mua</label>
                    <div class="input-group mb-0">
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.min_buy_qty}"
                            type="number" min="0" ng-model="product.min_buy_qty" disabled>
                        <span class="input-group-addon"><% product.base_unit_name %></span>
                    </div>

                </div>
                <div class="form-group custom-group">
                    <div class="border-checkbox-section">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="need_environment_tax" ng-model="product.need_environment_tax" disabled>
                            <label class="border-checkbox-label m-0" for="need_environment_tax">Tính thuế bảo vệ môi trường</label>
                        </div>
                    </div>

                </div>
                <div class="form-group custom-group">
                    <label class="form-label">Hệ số tính thuế bảo vệ môi trường</label>
                    <input class="form-control" ng-class="{'is-invalid': errors && errors.environment_tax_coefficient}"
                        type="number" min="0" ng-model="product.environment_tax_coefficient" ng-disabled="!product.need_environment_tax" disabled>

                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Kho hàng</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <label class="form-label">SL tồn kho tối thiểu</label>
                    <div class="input-group mb-0">
                        <input class="form-control" ng-class="{'is-invalid': errors && errors.min_stock_qty}"
                            type="number" min="0" ng-model="product.min_stock_qty" disabled>
                        <span class="input-group-addon"><% product.base_unit_name %></span>
                    </div>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Ảnh hàng hóa</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs md-tabs" role="tablist">
                    <li class="nav-item w-50 text-center">
                        <a class="nav-link active" data-toggle="tab" href="#tab1AnhDaiDien" role="tab">Ảnh
                            đại diện <span class="text-danger">(*)</span></a>
                        <div class="slide w-50"></div>
                    </li>
                    <li class="nav-item w-50 text-center">
                        <a class="nav-link" data-toggle="tab" href="#tab1AnhMoTa" role="tab">Ảnh mô tả</a>
                        <div class="slide w-50"></div>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="tab1AnhDaiDien">
                        <div class="product-avatar">
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.avatar}"
                                type="file" id="upload-avatar" accept="image/*" disabled>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.avatar">
                                <strong><% errors.avatar[0] %></strong>
                            </span>
                            <img ng-if="product.avatar" ng-src="<% product.avatar %>" class="mt-2 w-100">
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab1AnhMoTa">
                        <div class="dropzone" id="galleries">
                            <div class="dz-message" data-dz-message><span>Chọn ảnh để upload</span></div>
                        </div>
                        <div class="mt-2 product-galleries d-flex flex-wrap justify-content-center" ng-if="product.galleries && product.galleries.length"
                            ui-sortable ng-model="product.galleries" disabled>
                            <div class="position-relative m-1 product-gallery" ng-repeat="img in product.galleries">
                                <img ng-src="<% img %>" width="100" height="100">
                                <button type="button" class="btn btn-link fa fa-times text-danger delete-img" ng-click="deleteImg(img)"></button>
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
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="video in product.videos">
                        <td>
                            <input class="form-control" type="text" ng-model="video.name" ng-class="{'is-invalid': errors && errors['videos.' + $index + '.name']}" disabled>

                        </td>
                        <td>
                            <input class="form-control" type="text" ng-model="video.url" ng-class="{'is-invalid': errors && errors['videos.' + $index + '.url']}" disabled>

                        </td>

                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
<script>
    var table;
</script>
