<link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>
<style>
    .ui-datepicker {
        z-index: 10000 !important;
    }
</style>
<div class="modal fade" id="addNewProduct" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-full">
        <div class="modal-content modal-content-full">
            <div class="modal-header">
                <h4 id="myModalLabel" class="semi-bold">Thêm nhanh hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="max-height: 85vh; overflow: auto">
                <div class="row">
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin hàng hóa</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Tính chất hàng hóa <span class="text-danger">(*)</span></label>
                                            <select class="form-control select2-in-modal" ng-model="product.product_type">
                                                <option value="">Chọn tính chất hàng hóa</option>
                                                <option ng-repeat="type in product_types" ng-value="type.value" ng-selected="product.product_type == type.value">
                                                    <% type.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.product_type">
                                                <strong><% errors.product_type[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Ngày xóa hàng tạm</label>
                                            <div class="input-group mb-0">
                                                <input class="form-control date" type="text" ng-model="product.date_delete">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.date_delete">
                                                <strong><% errors.date_delete[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Model <span class="text-danger">(*)</span></label>
                                            <div class="input-group mb-0">
                                                <select ng-model="product.model_id" class="select2-model-in-modal form-control" name="model_id">
                                                    <option value="">Chọn model</option>
                                                </select>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-white" type="button" data-toggle="modal"
                                                            data-target="#createModel">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.model_id">
                                                <strong><% errors.model_id[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Lọa hàng hóa <span class="text-danger">(*)</span></label>
                                            <select class="form-control select2-in-modal" multiple ng-model="product.product_cate">
                                                <option value="">Chọn loại hàng hóa</option>
                                                <option ng-repeat="cate in cates" ng-value="cate.id" ng-selected="arrayInclude(product.product_cate, cate.id)"><% cate.name %></option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.product_cate">
                                                <strong><% errors.product_cate[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Tên hàng hóa <span class="text-danger">(*)</span></label>
                                            <span class="help">VD: "Súng phun sơn"</span>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                                                type="text" ng-model="product.name">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                                <strong><% errors.name[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Tên tiếng Anh</label>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors.english_name}"
                                                type="text" ng-model="product.english_name">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.english_name">
                                                <strong><% errors.english_name[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea class="form-control" rows="3" ng-class="{'is-invalid': errors && errors.note}" ng-model="product.note"></textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                        <strong><% errors.note[0] %></strong>
                                    </span>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Bảo hành</label>
                                        <div class="row">
                                            <div class="col-sm-6 pr-1">
                                                <div class="form-group">
                                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.guarantee}" ng-model="product.guarantee" type="number">
                                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.guarantee">
                                                        <strong><% errors.guarantee[0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 pl-1">
                                                <div class="form-group">
                                                    <select ng-model="product.guarantee_type" class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.guarantee_type}">
                                                        <option></option>
                                                        <option value="ngay" ng-selected="product.guarantee_type == 'ngay'">Ngày</option>
                                                        <option value="thang" ng-selected="product.guarantee_type == 'thang'">Tháng</option>
                                                        <option value="nam" ng-selected="product.guarantee_type == 'nam'">Năm</option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.guarantee_type">
                                                        <strong><% errors.guarantee_type[0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Định mức công lắp đặt</label>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors.norm}"
                                                ng-model="product.norm" type="number" step="0.001">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.norm">
                                                <strong><% errors.norm[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4>Thông số cơ bản <span class="text-danger">(*)</span></h4>
                            </div>
                            <div class="card-block">
                                {{-- Thông số Bắt buộc (thuộc tính sản phẩm) --}}
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label class="form-label">Trọng lượng(kg)</label>
											<input class="form-control" ng-model="product.weight">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors.weight[0] %></strong>
											</span>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label class="form-label">Kích thước(cm)</label>
											<input class="form-control" ng-model="product.size">
											<span class="invalid-feedback d-block" role="alert">
												<strong><% errors.size[0] %></strong>
											</span>
										</div>
									</div>
								</div>
                                <div class="form-group">
                                    <label class="form-label">Nhóm hàng hóa <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.group_id" ng-change="changeGroup()"
                                                class="select2-in-modal form-control" name="group_id">
                                            <option value="">Chọn nhóm hàng hóa</option>
                                            @foreach (App\Model\Product\Group::getForSelect() as $group)
                                                <option value="{{$group->id}}" ng-selected="product.group_id == {{$group->id}}">{{$group->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.group_id">
                                        <strong><% errors.group_id[0] %></strong>
                                    </span>
                                </div>
                                <label class="form-label" ng-if="product.attributes.length > 0">Thông số cơ bản<span
                                        class="text-danger">(*)</span></label>
                                <table class="table no-more-tables" ng-if="product.attributes.length > 0">
                                    <thead>
                                    <tr>
                                        <th>Tên</th>
                                        <th>Giá trị</th>
                                        <th>Đơn vị</th>
                                        <th class="v-align-middle">
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="attr in product.attributes track by $index">
                                        <td>
                                            <% attr.name %>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text"
                                                    ng-model="attr.value" ng-class="{'is-invalid': errors && errors['attribute.' + $index + '.value']}">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attribute.' + $index + '.value']">
                                                <strong><% errors['attribute.' + $index + '.value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select ng-model="attr.unittech_id"
                                                    class="select2-dynamic-modal form-control">
                                                <option value="">Chọn đơn vị</option>
                                                <option ng-repeat="i in unittechs" ng-value="i.id"><% i.name %></option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attribute.' + $index + '.unittech_id']">
                                                <strong><% errors['attribute.' + $index + '.unittech_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="attribute<% $index %>" ng-model="attr.require">
                                                    <label class="border-checkbox-label m-0" for="attribute<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4>Đặc điểm</h4>
                            </div>
                            <div class="card-block">
                                <div class="form-group">
                                    <textarea id="thongsokythuat" class="text-editor form-control" rows="10"
                                        ng-model="product.product_attributes" ck-editor>
                                    </textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.product_attributes">
                                        <strong><% errors.product_attributes[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card">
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
                                            <button class="btn btn-link text-danger" ng-click="product.removeUnit($index)" ng-if="!u.id && !u.is_base">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="javascript:void(0)">
                                            <button class="btn btn-link text-info" ng-click="product.addUnit()">
                                                <i class="fa fa-plus" ></i>
                                            </button>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="u in product.units" id="units<% $index %>" ng-class="{'active': product.unit == $index}">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label" ng-if="!u.is_base">Đơn vị <span class="text-danger">(*)</span></label>
                                                    <label class="form-label" ng-if="u.is_base">Đơn vị cơ bản<span class="text-danger">(*)</span></label>
                                                    <select ng-model="u.unit_id" class="select2-dynamic-modal form-control" ng-disabled="!u.can_edit">
                                                        <option value="">Chọn đơn vị</option>
                                                        <option ng-repeat="unit in u.availableUnits()" ng-value="unit.id" ng-selected="u.unit_id == unit.id"><% unit.name %></option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['units.' + $index + '.unit_id']">
                                                        <strong><% errors['units.' + $index + '.unit_id'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Hệ số quy đổi <span class="text-danger">(*)</span></label>
                                                    <input class="form-control" type="number" step=".1" ng-model="u._unit_coefficient" ng-if="!u.is_base" ng-disabled="!u.can_edit">
                                                    <input class="form-control" type="text" ng-value="1" ng-if="u.is_base" disabled>
                                                    <div ng-repeat="o in u.other_units" class="text-info">
                                                        <small><i>1 <% u.unit_name %> = <% u.unit_coefficient / o.unit_coefficient %> <% o.unit_name %></i></small>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['units.' + $index + '.coefficient']">
                                                        <strong><% errors['units.' + $index + '.coefficient'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Giá vốn <span class="text-danger">(*)</span></label>
                                                    <input class="form-control" type="text" ng-model="u.cost_price">
                                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['units.' + $index + '.cost_price']">
                                                        <strong><% errors['units.' + $index + '.cost_price'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Giá mua ngoài</label>
                                                    <input class="form-control" type="text" ng-model="u.buy_price">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['units.' + $index + '.buy_price'][0] %></strong>
                                                    </span>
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
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat="price in u.prices track by $index">
                                                    <td><% getNamePrice(price.price_type_id) %> <span class="text-danger">(*)</span></td>
                                                    <td>
                                                        <input class="form-control" ng-model="price.coefficient"  type="number" step=".1">
                                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.coefficient'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <% price.recipe_price | number %>
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-0">
                                                            <input class="form-control" ng-model="price.price" type="text">
                                                            <span class="input-group-addon">đ</span>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.price'][0] %></strong>
                                                        </span>

                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-0">
                                                            <input class="form-control" ng-model="price.sale_max_percent" type="text">
                                                            <span class="input-group-addon">%</span>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                            <strong><% errors['units.' + $parent.$parent.$index + '.prices.' + $parent.$index + '.sale_max_percent'][0] %></strong>
                                                        </span>
                                                    </td>
                                                </tr>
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
                                <div class="form-group">
                                    <label class="form-label">Thương hiệu <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.brand_id" name="brand_id"
                                            class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.brand_id}">
                                            <option value="">Chọn thương hiệu</option>
                                            @foreach (App\Model\Product\Brand::getForSelect() as $brand)
                                                <option value="{{$brand->id}}" ng-selected="product.brand_id == {{$brand->id}}">{{$brand->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.brand_id">
                                        <strong><% errors.brand_id[0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Xuất xứ <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.origin_id" name="origin_id"
                                                class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.origin_id}">
                                            <option value="">Chọn xuất xứ</option>
                                            @foreach (App\Model\Product\Origin::getForSelect() as $origin)
                                                <option value="{{$origin->id}}" ng-selected="product.origin_id == {{$origin->id}}">{{$origin->name}}</option>
                                            @endforeach
                                        </select>
                                        <!-- <span class="input-group-btn">
                                            <button class="btn btn-white" type="button" data-toggle="modal"
                                                    data-target="#createOrigin">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.origin_id">
                                        <strong><% errors.origin_id[0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Hãng sản xuất <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.manufacture_id" name="manufacture_id" ng-change="changeManufacture(product)"
                                                class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.manufacture_id}">
                                            <option value="">Chọn hãng sản xuất</option>
                                            @foreach (App\Model\Product\Manufacture::getForSelect() as $manufacture)
                                                <option value="{{$manufacture->id}}" ng-selected="product.manufacture_id == {{$manufacture->id}}">{{$manufacture->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufacture_id">
                                        <strong><% errors.manufacture_id[0] %></strong>
                                    </span>
                                </div>
                                <!-- <div class="form-group">
                                    <label class="form-label">Code đặt hàng </label>
                                    <select ng-model="product.barcodes"
                                            class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.barcodes}" multiple="multiple">
                                        <option ng-repeat="s in availableBarcode(product)" ng-value="s.id" ng-selected="arrayInclude(product.barcodes, s.id)"><% s.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.barcodes">
                                        <strong><% errors.barcodes[0] %></strong>
                                    </span>
                                    <button class="btn btn-link" ng-if="canCreateBarcode(product)"
                                        ng-click="createBarcodeModal(product)"><small><i class="fa fa-plus"></i> Thêm nhanh</small>
                                    </button>
                                </div> -->
                                <div class="form-group">
                                    <label class="form-label">Nhà cung cấp</label>
                                    <select class="form-control select2-in-modal" ng-model="product.suppliers" multiple="multiple">
                                        <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="arrayInclude(product.suppliers, s.id)"><% s.short_name %></option>
                                    </select>

                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.suppliers">
                                        <strong><% errors.suppliers[0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">%VAT</label>
                                    <div class="input-group mb-0">
                                        {{-- <input class="form-control" ng-model="product.vat_percent" type="text"> --}}
                                        <input class="form-control only-number-decimal" type="text"
                                        ng-model="product.vat_percent" only-number max-value="100" decimal-upto="2">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vat_percent">
                                        <strong><% errors.vat_percent[0] %></strong>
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
                                                type="file" id="upload-avatar" accept="image/*">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.avatar">
                                                <strong><% errors.avatar[0] %></strong>
                                            </span>
                                            <img ng-if="product.avatar" ng-src="<% product.avatar %>" class="mt-2 w-100">
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="tab1AnhMoTa">
                                        <div class="dropzone" id="galleries">
                                        </div>
                                        <div class="mt-2 product-galleries d-flex flex-wrap justify-content-center" ng-if="product.galleries && product.galleries.length"
                                            ui-sortable ng-model="product.galleries">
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
                                        <th ng-click="product.addVideo()"><i class="fa fa-plus" aria-hidden="true"></i></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="video in product.videos">
                                        <td>
                                            <input class="form-control" type="text" ng-model="video.name" ng-class="{'is-invalid': errors && errors['videos.' + $index + '.name']}">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['videos.' + $index + '.name']">
                                                <strong><% errors['videos.' + $index + '.name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="video.url" ng-class="{'is-invalid': errors && errors['videos.' + $index + '.url']}">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['videos.' + $index + '.url']">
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
                <hr>
                <div class="text-right">
                    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loadingTmpProduct">
                        <i ng-if="!loadingTmpProduct" class="fa fa-save"></i>
                        <i ng-if="loadingTmpProduct" class="fa fa-spin fa-spinner"></i>
                        Lưu
                    </button>
                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.sale.barcodes.createBarcode')
<script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script>
    Dropzone.autoDiscover = false;
    var table;
</script>
