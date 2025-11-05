<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
					<div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Hãng sản xuất</label>
							<span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.manufacture_id" ng-change="form.clearProducts()" ng-disabled="form.id">
								<option value="">Chọn hãng</option>
								<option ng-repeat="m in form.manufactures" value="<% m.id %>" ng-selected="m.id == form.manufacture_id">
									<% m.name %>
								</option>
							</select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['manufacture_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
							<th>Khách hàng</th>
                            <th>Tên hàng hóa</th>
                            <th>Mã hàng</th>
                            <th>Model</th>
							<th>Thương hiệu</th>
                            <th>ĐVT</th>
							<th>Trọng lượng (kg)</th>
							<th>Kích thước (cm)</th>
                            <th>SL</th>
							<th>Phương thúc vận chuyển</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="c in form.customers" ng-init="ic = $index">
                                <td rowspan="<% c.rowspan %>" class="text-center"><% $index + 1 %></td>
								<td rowspan="<% c.rowspan %>" style="width: 275px">
									<div class="input-group mb-0">
										<input type="text" class="form-control" placeholder="Khách hàng"
											ng-value="c.customer.fullname" disabled>
										<span class="input-group-btn">
											<button class="btn btn-default" type="button" ng-click="setCurrentCustomer(c); addCustomers()">
												<i class="fa fa-search"></i>
											</button>
										</span>
									</div>
									<span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['customers.' + ic + '.customer_id'][0] %></strong>
                                    </span>
									<button class="btn btn-link text-danger p-0" ng-click="form.removeCustomer($index)">
										<small>Xóa</small>
									</button>
								</td>
								<td colspan="8" class="p-0 border-none"></td>
								<td rowspan="<% c.rowspan %>">
									<select class="form-control select2-dynamic" ng-model="c.shipping_method">
                                        <option value="">Chọn phương thức vận chuyển</option>
                                        <option ng-repeat="m in c.shipping_methods" value="<% m.id %>" ng-selected="c.shipping_method == m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['customers.' + ic + '.shipping_method'][0] %></strong>
                                    </span>
								</td>
                            </tr>
							<tr ng-repeat="product in c.products" ng-init="ip = $index">
								<td>
									<div><% product.product.name || product.product.product_name %></div>
									<button class="btn btn-link text-danger p-0" ng-click="c.removeProduct($index)">
										<small>Xóa</small>
									</button>
								</td>
                                <td><% product.product.code %></td>
                                <td><% product.product.model.name %></td>
								<td><% product.product.brand.name %></td>
                                <td>
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['customers.' + ic + '.products.' + ip + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center"><% product.product.weight %></td>
								<td class="text-center"><% product.product.size %></td>
								<td class="cost-cell">
									<input class="form-control" ng-model="product.qty">
									<span class="invalid-feedback d-block" role="alert">
										<strong><% errors['customers.' + ic + '.products.' + ip + '.qty'][0] %></strong>
                                    </span>
								</td>
							</tr>
							<tr>
								<td colspan="8">
									<button ng-disabled="!form.manufacture_id" class="btn btn-link p-0" ng-click="setCurrentCustomer(c); searchProduct()">
										<i class="fa fa-plus"></i> Thêm hàng hóa
									</button>
								</td>
							</tr>
							<tr ng-repeat-end></tr>
                            <tr>
                                <td colspan="11">
                                    <button class="btn btn-link p-0" ng-click="form.addCustomer()">
										<i class="fa fa-plus"></i> Thêm khách hàng
									</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['customers'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchCustomer')
<div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
    aria-hidden="true">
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
                                <select class="select2-in-modal form-control" ng-model="search.brand_id">
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="brand in brands" value="<% brand.id %>"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.group_id">
                                    <option value="">Nhóm hàng hóa</option>
                                    <option ng-repeat="group in availableGroup(search)" value="<% group.id %>"><% group.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" disabled>
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>" ng-selected="form.manufacture_id == manufacture.id">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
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
                                <select class="select2-in-modal form-control"
                                    ng-model="search.product_type">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                        ng-model="search.product_cate">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_cate in cates" value="<% product_cate.id %>">
                                        <% product_cate.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-model-in-modal form-control"
                                    ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Mã hàng hóa" type="text"
                                    ng-model="search.code">
                            </div>
                            <div class="w-25 p-1">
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
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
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
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('DeliveryCostAskingRequest.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
