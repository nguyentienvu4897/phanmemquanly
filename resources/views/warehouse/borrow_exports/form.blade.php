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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn phiếu yêu cầu xuất bán hàng mượn</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchBorrowExportRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Phiếu yêu cầu xuất bán hàng mượn..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['borrow_export_request_id']">
                                <strong><% errors['borrow_export_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Phiếu xuất mượn</label>
                            <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                    class="m-1 px-2 py-1 btn btn-secondary">
                                    <a class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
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
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive" ng-if="form.borrow_export_request_id">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Đơn giá</th>
                            <th rowspan="2">Số lượng</th>
                            <th colspan="3">Chi tiết</th>
                        </tr>
                        <tr>
                            <th style="min-width: 120px">Phiếu mượn</th>
                            <th style="min-width: 100px">Đang mượn</th>
                            <th style="min-width: 100px">Xuất</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products" ng-class="{'invalid': !product.is_valid}">
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <div><% product.product_name %></div>
                                    <div><b>Model: </b><% product.model_name %></div>
                                    <div><b>Mã: </b><% product.code %></div>
                                    <div><b>Thương hiệu: </b><% product.brand_name %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_export_qty | number %></td>
                                <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                    Chưa có phiếu mượn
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
                        </tbody>
                    </table>
                </div>
                <div ng-if="!form.borrow_export_request_id">Chưa chọn phiếu yêu cầu</div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
