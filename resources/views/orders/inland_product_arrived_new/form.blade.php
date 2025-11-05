<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                       ng-model="form.inland_buy_contract_new_code" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button" ng-click="form.inlandBuyContractNewModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.inland_buy_contract_new_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                <input class="border-checkbox" type="checkbox" id="nhap_thang" ng-model="form.is_import_direct" ng-checked="form.is_import_direct == 1" ng-disabled="show">
                                <label class="border-checkbox-label" for="nhap_thang">Nhập thẳng</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="!form.is_import_direct">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Kho nhập</label>
                            <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="show">
                                <option value="">Chọn kho nhập</option>
                                <option ng-repeat="s in warehouses" value="<% s.id %>" ng-selected="s.id == form.warehouse_id">
                                    <% s.full_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['warehouse_id']">
                                <strong><% errors['warehouse_id'][0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Dự kiến về kho</label>
							<input type="text" class="form-control date" ng-model="form.expected_time" ng-disabled="show" />
                            <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['expected_time']">
                                <strong><% errors['expected_time'][0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
							<input type="text" class="form-control" ng-model="form.note" ng-disabled="show" />
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>Chi tiết</h4>
                <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                    <div class="border-checkbox-group border-checkbox-group-primary">
                        <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                        <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                    </div>
                </div>
            </div>
            <div class="card-block">
                <div class="card-header d-flex">
                    <h4>1. Hàng hóa</h4>
                </div>
                <div class="mb-5 basic-table" style="max-height: 700px;">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th class="space-normal">PI</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Code đặt hàng</th>
                                <th class="td-width-350">Hàng hóa</th>
                                <th>ĐVT</th>
                                <th class="space-normal">Tổng SL</th>
                                <th class="td-width-350">Khách hàng</th>
                                <th class="space-normal" ng-if="!show">SL Hợp đồng</th>
                                <th class="space-normal">SL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                    <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
                                    <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.all_barcodes %></td>
                                <td rowspan="<% product.rowspan %>" class="td-width-300 v-align-middle">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Mã hàng:</b> <% product.product.code %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>

                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                    <% product.qty | number %>
                                </td>
                            </tr>
                            <tr ng-repeat="(indexDetail, c) in product.details">
                                <td class="v-align-middle td-width-300">
                                    <div ng-if="c.type == 1">
                                        <% c.customer.code %>
                                        <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                        </div>

                                        <div ng-if="form.expand">
                                            <div><b>Tên khách:</b> <% c.customer_name %></div>
                                            <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                            <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                        </div>
                                    </div>

                                    <div ng-if="c.type == 2">
                                        <div> <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                        </div>
                                        <b>Tồn kho</b>
                                    </div>
                                </td>
                                <td class="text-center v-align-middle" ng-if="!show">
                                    <% c.contract_qty | number %>
                                </td>
                                <td class="v-align-middle">
                                    <input class="form-control text-left" type="text" ng-model="c.qty" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['products.' + $index + '.details.' + indexDetail + '.qty']">
                                        <strong><% errors['products.' + $index + '.details.' + indexDetail + '.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-end class="p-0 border-none"></tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="11">Không có hàng hóa</td>
                            </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['products'][0] %></strong>
                    </span>
                </div>

                <div class="card-header d-flex">
                    <h4>2. Khuyến mại</h4>
                </div>
                <div class="mb-5">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th class="td-width-300">Hàng hóa</th>
                                <th>ĐVT</th>
                                <th ng-if="!show">SL Hợp đồng</th>
                                <th>SL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.promotions">
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="td-width-300">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Mã hàng:</b> <% product.product.code %></div>
                                    <div><b>Model:</b> <% product.model_name %></div>
                                </td>
                                <td><% product.unit_name %></td>
                                <td ng-if="!show"><% product.contract_qty | number %></td>
                                <td>
                                    <input class="form-control" type="text" ng-model="product.qty" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['promotions.' + $index + '.qty']">
                                        <strong><% errors['promotions.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-if="!form.promotions.length">
                                <td colspan="8">Không có hàng khuyến mại</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
<hr>
<div class="text-right">
	<button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)" ng-if="!show">
		<i ng-if="!loading.submit" class="fa fa-save"></i>
		<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
		Lưu và duyệt
	</button>
	<a href="{{ route('inlandProductArrivedNew.index') }}" class="btn btn-danger btn-cons">
		<i class="fa fa-remove"></i> Quay lại
	</a>
</div>
