<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Phiếu xuất mượn</label>
                            <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                    class="m-1 px-2 py-1 btn btn-info">
                                    <a class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeRequest($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 px-2 py-1 btn btn-info">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm phiếu xuất mượn" ng-click="searchProductExportRequest.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                        <label>Ghi chú</label>
                        <input type="text" class="form-control" ng-model="form.note">
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['note']">
                            <strong><% errors['note'][0] %></strong>
                        </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                    title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Đơn giá</th>
                            <th rowspan="2" class="text-center">Số lượng xuất</th>
                            <th colspan="3" class="text-center">Chi tiết</th>
                            <th rowspan="2">Thành tiền</th>
                            <th rowspan="2" class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        <tr>
                            <th style="min-width: 120px">Phiếu mượn</th>
                            <th style="min-width: 100px">Đang mượn</th>
                            <th style="min-width: 100px">Xuất</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products" ng-class="{'disabled': !product.can_export, 'invalid': !product.is_valid}">
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <div><% product.product_name %></div>
                                    <div><b>Model: </b><% product.model_name || product.model.name %></div>
                                    <div><b>Mã: </b><% product.code %></div>
                                    <div><b>Thương hiệu: </b><% product.brand_name || product.brand.name %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" ng-change="updateStockCombo(form)">
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.unit_id']">
                                        <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_export_qty | number %></td>
                                <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                    Chưa có phiếu mượn
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.total_amount | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_export, 'invalid': !d.is_valid}">
                                <td class="text-center v-align-middle">
                                    <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                        <% d.product_export_request.code %>
                                    </a>
                                </td>
                                <td class="text-center v-align-middle"><% d.borrowed_qty %></td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control short-quantity" ng-model="d.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="form.products.length">
                                <td colspan="8" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-right"><b><% form.sum_amount | number %></b></td>
                                <td></td>
                            </tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="10">Không có hàng hóa</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
